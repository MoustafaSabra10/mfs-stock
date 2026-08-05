import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../db/database.dart';
import '../models/order.dart';
import '../theme.dart';
import 'order_detail_screen.dart';
import 'create_order_screen.dart';

final _fmt      = NumberFormat('#,##0.00');
final _fmtFull  = DateFormat('d MMM yyyy');
final _fmtGroup = DateFormat('MMMM yyyy');

class OrdersScreen extends StatefulWidget {
  const OrdersScreen({super.key});
  @override
  State<OrdersScreen> createState() => _OrdersScreenState();
}

class _OrdersScreenState extends State<OrdersScreen> {
  List<Order> _orders  = [];
  bool        _loading = false;
  String      _search  = '';

  @override
  void initState() { super.initState(); _load(); }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final rows = await DB.query(
          "SELECT * FROM orders ORDER BY sold_at DESC LIMIT 500");
      if (mounted) setState(() { _orders = rows.map(Order.fromRow).toList(); _loading = false; });
    } catch (e) {
      if (mounted) setState(() => _loading = false);
    }
  }

  List<Order> get _filtered => _search.isEmpty
      ? _orders
      : _orders.where((o) => o.clientName.toLowerCase().contains(_search)).toList();

  List<MapEntry<String, List<Order>>> _groupByMonth(List<Order> orders) {
    final map = <String, List<Order>>{};
    for (final o in orders) {
      final key = _fmtGroup.format(o.soldAt);
      map.putIfAbsent(key, () => []).add(o);
    }
    return map.entries.toList();
  }

  // ── Delete a list of orders (restores stock) ───────────────────────────────

  Future<void> _deleteOrders(List<Order> orders, String label) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Text('Clear $label?'),
        content: Text(
          'Delete ${orders.length} ${orders.length == 1 ? 'order' : 'orders'}? '
          'Stock will be restored for all items.',
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Clear', style: TextStyle(color: AppTheme.danger)),
          ),
        ],
      ),
    );
    if (ok != true || !mounted) return;

    for (final order in orders) {
      // Fetch items to restore stock
      final items = await DB.query(
        "SELECT product_id, series_sold FROM order_items WHERE order_id = ${order.id}",
      );
      for (final item in items) {
        final pid     = int.tryParse(item['product_id'] ?? '0') ?? 0;
        final series  = int.tryParse(item['series_sold'] ?? '0') ?? 0;
        if (pid > 0 && series > 0) {
          await DB.execute(
            "UPDATE products SET stock_series = stock_series + $series WHERE id = $pid",
          );
        }
      }
      await DB.execute("DELETE FROM order_items WHERE order_id = ${order.id}");
      await DB.execute("DELETE FROM orders WHERE id = ${order.id}");
    }

    _load();
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: Text('$label cleared — ${orders.length} ${orders.length == 1 ? 'order' : 'orders'} removed'),
        backgroundColor: AppTheme.success,
      ));
    }
  }

  @override
  Widget build(BuildContext context) {
    final groups = _groupByMonth(_filtered);

    return Scaffold(
      backgroundColor: AppTheme.background,
      body: Column(
        children: [
          // ── Header ──────────────────────────────────────────────────
          Container(
            color: Colors.white,
            padding: const EdgeInsets.fromLTRB(24, 20, 20, 14),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Row(
                  children: [
                    const Expanded(
                      child: Text('Orders',
                          style: TextStyle(
                              fontSize: 22, fontWeight: FontWeight.w800, color: AppTheme.textDark)),
                    ),
                    if (_orders.isNotEmpty)
                      TextButton.icon(
                        icon: const Icon(Icons.delete_sweep_rounded, size: 16),
                        label: const Text('Clear All', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600)),
                        style: TextButton.styleFrom(
                          foregroundColor: AppTheme.danger,
                          padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 8),
                        ),
                        onPressed: () => _deleteOrders(_orders, 'All Orders'),
                      ),
                    const SizedBox(width: 6),
                    FilledButton.icon(
                      onPressed: () async {
                        await Navigator.push(context,
                            MaterialPageRoute(builder: (_) => const CreateOrderScreen()));
                        _load();
                      },
                      icon: const Icon(Icons.add_rounded, size: 18),
                      label: const Text('New Order', style: TextStyle(fontWeight: FontWeight.w600)),
                      style: FilledButton.styleFrom(
                        backgroundColor: AppTheme.primary,
                        padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                      ),
                    ),
                  ],
                ),
                const SizedBox(height: 14),
                TextField(
                  decoration: InputDecoration(
                    hintText: 'Search by client name…',
                    prefixIcon: const Icon(Icons.search_rounded, color: AppTheme.textLight, size: 20),
                    contentPadding: const EdgeInsets.symmetric(vertical: 10),
                    filled: true, fillColor: AppTheme.background,
                    border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(10),
                        borderSide: const BorderSide(color: AppTheme.border)),
                    enabledBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(10),
                        borderSide: const BorderSide(color: AppTheme.border)),
                    focusedBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(10),
                        borderSide: const BorderSide(color: AppTheme.primary, width: 1.5)),
                  ),
                  onChanged: (v) => setState(() => _search = v.toLowerCase()),
                ),
              ],
            ),
          ),

          // ── List ────────────────────────────────────────────────────
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator(color: AppTheme.primary))
                : _filtered.isEmpty
                    ? Center(
                        child: Column(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            const Icon(Icons.receipt_long_outlined, size: 48, color: AppTheme.textLight),
                            const SizedBox(height: 12),
                            Text(
                              _search.isEmpty ? 'No orders yet' : 'No results for "$_search"',
                              style: const TextStyle(color: AppTheme.textMid, fontSize: 15),
                            ),
                          ],
                        ),
                      )
                    : RefreshIndicator(
                        color: AppTheme.primary,
                        onRefresh: _load,
                        child: ListView(
                          padding: const EdgeInsets.fromLTRB(16, 12, 16, 32),
                          children: [
                            for (final group in groups) ...[
                              _MonthHeader(
                                label: group.key,
                                count: group.value.length,
                                onClear: () => _deleteOrders(group.value, group.key),
                              ),
                              const SizedBox(height: 8),
                              ...group.value.map((o) => _OrderTile(
                                    order: o,
                                    onTap: () async {
                                      await Navigator.push(context,
                                          MaterialPageRoute(
                                              builder: (_) => OrderDetailScreen(orderId: o.id)));
                                      _load();
                                    },
                                  )),
                              const SizedBox(height: 16),
                            ],
                          ],
                        ),
                      ),
          ),
        ],
      ),
    );
  }
}

// ── Month section header ───────────────────────────────────────────────────────

class _MonthHeader extends StatelessWidget {
  final String label;
  final int count;
  final VoidCallback? onClear;
  const _MonthHeader({required this.label, required this.count, this.onClear});

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Container(width: 3, height: 14,
            decoration: BoxDecoration(
                color: AppTheme.primary, borderRadius: BorderRadius.circular(2))),
        const SizedBox(width: 8),
        Text(label,
            style: const TextStyle(
                fontSize: 13, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
        const SizedBox(width: 8),
        Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
          decoration: BoxDecoration(
              color: AppTheme.indigo50, borderRadius: BorderRadius.circular(20)),
          child: Text('$count',
              style: const TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: AppTheme.primary)),
        ),
        const Spacer(),
        if (onClear != null)
          TextButton.icon(
            icon: const Icon(Icons.delete_sweep_rounded, size: 13),
            label: const Text('Clear', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600)),
            style: TextButton.styleFrom(
              foregroundColor: AppTheme.danger,
              padding: const EdgeInsets.symmetric(horizontal: 6, vertical: 3),
              minimumSize: Size.zero,
              tapTargetSize: MaterialTapTargetSize.shrinkWrap,
            ),
            onPressed: onClear,
          ),
      ],
    );
  }
}

// ── Order tile ────────────────────────────────────────────────────────────────

class _OrderTile extends StatelessWidget {
  final Order order;
  final VoidCallback onTap;
  const _OrderTile({required this.order, required this.onTap});

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(14),
        child: Container(
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 13),
          decoration: AppTheme.cardDecoration,
          child: Row(
            children: [
              Container(
                width: 42, height: 42,
                decoration: BoxDecoration(
                    gradient: AppTheme.primaryGradient,
                    borderRadius: BorderRadius.circular(12)),
                child: Center(
                  child: Text(
                    order.clientName.isNotEmpty ? order.clientName[0].toUpperCase() : '?',
                    style: const TextStyle(
                        color: Colors.white, fontWeight: FontWeight.w800, fontSize: 17),
                  ),
                ),
              ),
              const SizedBox(width: 12),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(order.clientName,
                        style: const TextStyle(
                            fontWeight: FontWeight.w700, color: AppTheme.textDark, fontSize: 14)),
                    const SizedBox(height: 2),
                    Text(_fmtFull.format(order.soldAt),
                        style: const TextStyle(fontSize: 11, color: AppTheme.textLight)),
                  ],
                ),
              ),
              Column(
                crossAxisAlignment: CrossAxisAlignment.end,
                children: [
                  Text('\$${_fmt.format(order.totalRevenue)}',
                      style: const TextStyle(
                          fontWeight: FontWeight.w700, color: AppTheme.textDark, fontSize: 14)),
                  const SizedBox(height: 3),
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                    decoration: BoxDecoration(
                        color: AppTheme.success.withOpacity(0.1),
                        borderRadius: BorderRadius.circular(20)),
                    child: Text('+\$${_fmt.format(order.profit)}',
                        style: const TextStyle(
                            fontSize: 11, color: AppTheme.success, fontWeight: FontWeight.w600)),
                  ),
                ],
              ),
              const SizedBox(width: 6),
              const Icon(Icons.chevron_right_rounded, color: AppTheme.textLight, size: 18),
            ],
          ),
        ),
      ),
    );
  }
}
