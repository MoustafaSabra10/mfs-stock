import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../db/database.dart';
import '../models/order.dart';
import '../models/order_item.dart';
import '../theme.dart';

final _fmt     = NumberFormat('#,##0.00');
final _fmtDate = DateFormat('d MMMM yyyy');

class OrderDetailScreen extends StatefulWidget {
  final int orderId;
  const OrderDetailScreen({super.key, required this.orderId});
  @override
  State<OrderDetailScreen> createState() => _OrderDetailScreenState();
}

class _OrderDetailScreenState extends State<OrderDetailScreen> {
  late Future<Order> _future;

  @override
  void initState() { super.initState(); _future = _load(); }

  Future<Order> _load() async {
    final rows = await DB.query("SELECT * FROM orders WHERE id = :id", {'id': widget.orderId});
    if (rows.isEmpty) throw Exception('Order not found');
    final order = Order.fromRow(rows.first);

    final itemRows = await DB.query(
      "SELECT oi.*, p.name AS product_name, p.pieces_per_series "
      "FROM order_items oi "
      "LEFT JOIN products p ON p.id = oi.product_id "
      "WHERE oi.order_id = :id",
      {'id': widget.orderId},
    );
    order.items = itemRows.map(OrderItem.fromRow).toList();
    return order;
  }

  Future<void> _deleteOrder(Order order) async {
    final confirm = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text('Delete Order?'),
        content: const Text('Stock will be restored. This cannot be undone.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Delete', style: TextStyle(color: AppTheme.danger)),
          ),
        ],
      ),
    );
    if (confirm != true || !mounted) return;

    for (final item in order.items) {
      await DB.execute(
        "UPDATE products SET stock_series = stock_series + ${item.seriesSold} WHERE id = ${item.productId}",
      );
    }
    await DB.execute("DELETE FROM order_items WHERE order_id = ${order.id}");
    await DB.execute("DELETE FROM orders WHERE id = ${order.id}");

    if (mounted) Navigator.pop(context);
  }

  @override
  Widget build(BuildContext context) {
    return FutureBuilder<Order>(
      future: _future,
      builder: (ctx, snap) {
        if (snap.connectionState == ConnectionState.waiting) {
          return const Scaffold(body: Center(child: CircularProgressIndicator(color: AppTheme.primary)));
        }
        if (snap.hasError) {
          return Scaffold(
            appBar: AppBar(title: const Text('Order Detail')),
            body: Center(child: Text('Error: ${snap.error}')),
          );
        }
        final order = snap.data!;
        return Scaffold(
          backgroundColor: AppTheme.background,
          body: CustomScrollView(
            slivers: [
              _buildHeader(order),
              SliverPadding(
                padding: const EdgeInsets.fromLTRB(16, 16, 16, 32),
                sliver: SliverList(
                  delegate: SliverChildListDelegate([
                    _itemsCard(order),
                    const SizedBox(height: 14),
                    _summaryCard(order),
                    const SizedBox(height: 24),
                    SizedBox(
                      width: double.infinity,
                      child: OutlinedButton.icon(
                        style: OutlinedButton.styleFrom(
                          foregroundColor: AppTheme.danger,
                          side: const BorderSide(color: AppTheme.danger),
                          padding: const EdgeInsets.symmetric(vertical: 14),
                          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                        ),
                        icon: const Icon(Icons.delete_outline_rounded),
                        label: const Text('Delete Order', style: TextStyle(fontWeight: FontWeight.w600)),
                        onPressed: () => _deleteOrder(order),
                      ),
                    ),
                  ]),
                ),
              ),
            ],
          ),
        );
      },
    );
  }

  SliverAppBar _buildHeader(Order order) {
    return SliverAppBar(
      expandedHeight: 130,
      pinned: true,
      backgroundColor: AppTheme.primary,
      foregroundColor: Colors.white,
      flexibleSpace: FlexibleSpaceBar(
        background: Container(
          decoration: const BoxDecoration(gradient: AppTheme.primaryGradient),
          child: SafeArea(
            child: Padding(
              padding: const EdgeInsets.fromLTRB(20, 54, 20, 16),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(order.clientName,
                      style: const TextStyle(color: Colors.white, fontSize: 21, fontWeight: FontWeight.w800)),
                  Text(_fmtDate.format(order.soldAt),
                      style: const TextStyle(color: Colors.white70, fontSize: 13)),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }

  // ── Items card ──────────────────────────────────────────────────────────────

  Widget _itemsCard(Order order) {
    return Container(
      decoration: AppTheme.cardDecoration,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Padding(
            padding: EdgeInsets.fromLTRB(16, 14, 16, 0),
            child: Row(children: [
              Icon(Icons.shopping_bag_outlined, size: 16, color: AppTheme.primary),
              SizedBox(width: 7),
              Text('Order Items',
                  style: TextStyle(fontWeight: FontWeight.w700, color: AppTheme.textDark, fontSize: 15)),
            ]),
          ),
          const Divider(height: 20, indent: 16, endIndent: 16),
          ...order.items.asMap().entries.map((e) {
            final isLast = e.key == order.items.length - 1;
            return Column(
              children: [
                _ItemDetail(item: e.value),
                if (!isLast) const Divider(height: 1, indent: 16, endIndent: 16, color: AppTheme.border),
              ],
            );
          }),
          const SizedBox(height: 4),
        ],
      ),
    );
  }

  // ── Summary card ────────────────────────────────────────────────────────────

  Widget _summaryCard(Order order) {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: AppTheme.cardDecoration,
      child: Column(
        children: [
          _summaryRow('Total Revenue', '\$${_fmt.format(order.totalRevenue)}', AppTheme.textDark),
          const SizedBox(height: 8),
          _summaryRow('Total Cost', '\$${_fmt.format(order.totalCost)}', AppTheme.textMid),
          const Divider(height: 20),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text('Profit',
                  style: TextStyle(fontWeight: FontWeight.w700, fontSize: 16, color: AppTheme.textDark)),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 6),
                decoration: BoxDecoration(
                  color: AppTheme.success.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Text('+\$${_fmt.format(order.profit)}',
                    style: const TextStyle(
                        color: AppTheme.success, fontWeight: FontWeight.w700, fontSize: 16)),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _summaryRow(String label, String value, Color color) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: const TextStyle(color: AppTheme.textMid)),
        Text(value, style: TextStyle(fontWeight: FontWeight.w600, color: color)),
      ],
    );
  }
}

// ── Per-item detail widget ─────────────────────────────────────────────────────

class _ItemDetail extends StatelessWidget {
  final OrderItem item;
  const _ItemDetail({required this.item});

  @override
  Widget build(BuildContext context) {
    return Padding(
      padding: const EdgeInsets.fromLTRB(16, 12, 16, 12),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // Product name
          Text(
            item.productName ?? 'Deleted product',
            style: const TextStyle(fontWeight: FontWeight.w700, color: AppTheme.textDark, fontSize: 14),
          ),
          const SizedBox(height: 10),

          // Series → pieces row
          Row(children: [
            // Series badge
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 4),
              decoration: BoxDecoration(
                color: AppTheme.indigo50,
                borderRadius: BorderRadius.circular(8),
              ),
              child: Row(mainAxisSize: MainAxisSize.min, children: [
                const Icon(Icons.layers_rounded, size: 12, color: AppTheme.primary),
                const SizedBox(width: 4),
                Text('${item.seriesSold} series',
                    style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: AppTheme.primary)),
              ]),
            ),
            const Padding(
              padding: EdgeInsets.symmetric(horizontal: 6),
              child: Icon(Icons.arrow_forward_rounded, size: 13, color: AppTheme.textLight),
            ),
            // Total pieces badge
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 4),
              decoration: BoxDecoration(
                color: AppTheme.background,
                borderRadius: BorderRadius.circular(8),
                border: Border.all(color: AppTheme.border),
              ),
              child: Row(mainAxisSize: MainAxisSize.min, children: [
                const Icon(Icons.straighten_rounded, size: 12, color: AppTheme.textMid),
                const SizedBox(width: 4),
                Text('${item.piecesSold} pcs',
                    style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600, color: AppTheme.textMid)),
              ]),
            ),
            const Spacer(),
            // Total revenue
            Text('\$${_fmt.format(item.totalRevenue)}',
                style: const TextStyle(
                    fontWeight: FontWeight.w800, color: AppTheme.textDark, fontSize: 15)),
          ]),

          const SizedBox(height: 7),

          // Price per piece + cost + profit
          Row(children: [
            Text('\$${_fmt.format(item.sellPerPiece)} per piece',
                style: const TextStyle(fontSize: 11, color: AppTheme.textLight)),
            const Spacer(),
            Text('Cost \$${_fmt.format(item.totalCost)}',
                style: const TextStyle(fontSize: 11, color: AppTheme.textMid)),
            const SizedBox(width: 8),
            Container(
              padding: const EdgeInsets.symmetric(horizontal: 7, vertical: 2),
              decoration: BoxDecoration(
                color: AppTheme.success.withOpacity(0.1),
                borderRadius: BorderRadius.circular(6),
              ),
              child: Text('+\$${_fmt.format(item.profit)}',
                  style: const TextStyle(
                      fontSize: 11, fontWeight: FontWeight.w600, color: AppTheme.success)),
            ),
          ]),
        ],
      ),
    );
  }
}
