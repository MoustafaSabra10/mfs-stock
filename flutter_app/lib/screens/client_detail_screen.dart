import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../db/database.dart';
import '../theme.dart';
import 'order_detail_screen.dart';

final _fmt     = NumberFormat('#,##0.00');
final _fmtDate = DateFormat('d MMM yyyy');

class ClientDetailScreen extends StatefulWidget {
  final String clientName;
  const ClientDetailScreen({super.key, required this.clientName});
  @override
  State<ClientDetailScreen> createState() => _ClientDetailScreenState();
}

class _ClientDetailScreenState extends State<ClientDetailScreen> {
  Map<String, dynamic>? _data;
  bool _loading = true;

  @override
  void initState() { super.initState(); _load(); }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final statsRows = await DB.query(
        "SELECT COUNT(*) AS cnt, SUM(total_revenue) AS rev, SUM(profit) AS prof, MIN(sold_at) AS since "
        "FROM orders WHERE client_name = :name",
        {'name': widget.clientName},
      );
      // Fetch orders with product names + totals joined in
      final orderRows = await DB.query(
        "SELECT o.id, o.total_revenue, o.profit, o.sold_at, "
        "GROUP_CONCAT(p.name ORDER BY p.name SEPARATOR ', ') AS products, "
        "COALESCE(SUM(oi.series_sold), 0) AS total_series, "
        "COALESCE(SUM(oi.pieces_sold), 0) AS total_pieces, "
        "COUNT(DISTINCT oi.id) AS item_count "
        "FROM orders o "
        "LEFT JOIN order_items oi ON oi.order_id = o.id "
        "LEFT JOIN products p ON p.id = oi.product_id "
        "WHERE o.client_name = :name "
        "GROUP BY o.id "
        "ORDER BY o.sold_at DESC",
        {'name': widget.clientName},
      );
      if (mounted) {
        setState(() {
          _data = {'stats': statsRows.first, 'orders': orderRows};
          _loading = false;
        });
      }
    } catch (e) {
      if (mounted) setState(() => _loading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator(color: AppTheme.primary)));
    }
    if (_data == null) {
      return Scaffold(appBar: AppBar(title: Text(widget.clientName)));
    }

    final stats   = _data!['stats'] as Map<String, String?>;
    final orders  = _data!['orders'] as List<Map<String, String?>>;
    final revenue = double.tryParse(stats['rev']  ?? '0') ?? 0;
    final profit  = double.tryParse(stats['prof'] ?? '0') ?? 0;
    final cnt     = int.tryParse(stats['cnt']     ?? '0') ?? 0;
    final since   = DateTime.tryParse(stats['since'] ?? '');

    return Scaffold(
      backgroundColor: AppTheme.background,
      body: CustomScrollView(
        slivers: [
          // ── Gradient header ────────────────────────────────────────────
          SliverAppBar(
            expandedHeight: 200,
            pinned: true,
            backgroundColor: AppTheme.primary,
            foregroundColor: Colors.white,
            flexibleSpace: FlexibleSpaceBar(
              background: Container(
                decoration: const BoxDecoration(gradient: AppTheme.primaryGradient),
                child: SafeArea(
                  child: Padding(
                    padding: const EdgeInsets.fromLTRB(20, 54, 20, 20),
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Row(children: [
                          Container(
                            width: 46, height: 46,
                            decoration: BoxDecoration(
                              color: Colors.white.withOpacity(0.2),
                              borderRadius: BorderRadius.circular(14),
                            ),
                            child: Center(
                              child: Text(
                                widget.clientName.isNotEmpty ? widget.clientName[0].toUpperCase() : '?',
                                style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w800, fontSize: 21),
                              ),
                            ),
                          ),
                          const SizedBox(width: 12),
                          Expanded(
                            child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                              Text(widget.clientName,
                                  style: const TextStyle(color: Colors.white, fontSize: 19, fontWeight: FontWeight.w800)),
                              if (since != null)
                                Text('Client since ${_fmtDate.format(since)}',
                                    style: const TextStyle(color: Colors.white70, fontSize: 12)),
                            ]),
                          ),
                          Container(
                            padding: const EdgeInsets.symmetric(horizontal: 11, vertical: 5),
                            decoration: BoxDecoration(
                              color: Colors.white.withOpacity(0.2),
                              borderRadius: BorderRadius.circular(20),
                            ),
                            child: Text('$cnt orders',
                                style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w600, fontSize: 12)),
                          ),
                        ]),
                        const SizedBox(height: 14),
                        Row(children: [
                          Expanded(child: _headerStat('Total Revenue', '\$${_fmt.format(revenue)}')),
                          const SizedBox(width: 10),
                          Expanded(child: _headerStat('Total Profit', '+\$${_fmt.format(profit)}')),
                        ]),
                      ],
                    ),
                  ),
                ),
              ),
            ),
          ),

          // ── Order history list ─────────────────────────────────────────
          SliverPadding(
            padding: const EdgeInsets.fromLTRB(16, 16, 16, 32),
            sliver: SliverList(
              delegate: SliverChildListDelegate([
                Row(children: [
                  const Icon(Icons.history_rounded, size: 16, color: AppTheme.textMid),
                  const SizedBox(width: 6),
                  const Text('Order History',
                      style: TextStyle(fontWeight: FontWeight.w700, fontSize: 15, color: AppTheme.textDark)),
                  const Spacer(),
                  Text('$cnt ${cnt == 1 ? 'order' : 'orders'}',
                      style: const TextStyle(fontSize: 12, color: AppTheme.textLight)),
                ]),
                const SizedBox(height: 12),
                if (orders.isEmpty)
                  Container(
                    padding: const EdgeInsets.all(32),
                    decoration: AppTheme.cardDecoration,
                    child: const Center(
                      child: Text('No orders yet', style: TextStyle(color: AppTheme.textLight)),
                    ),
                  )
                else
                  ...orders.asMap().entries.map((e) {
                    final idx      = e.key;
                    final row      = e.value;
                    final orderId  = int.tryParse(row['id'] ?? '0') ?? 0;
                    final orderNum = orders.length - idx;
                    final rev      = double.tryParse(row['total_revenue'] ?? '0') ?? 0;
                    final prof     = double.tryParse(row['profit'] ?? '0') ?? 0;
                    final series   = int.tryParse(row['total_series'] ?? '0') ?? 0;
                    final pieces   = int.tryParse(row['total_pieces'] ?? '0') ?? 0;
                    final items    = int.tryParse(row['item_count'] ?? '0') ?? 0;
                    final date     = DateTime.tryParse(row['sold_at'] ?? '') ?? DateTime.now();
                    final products = row['products'] ?? '';

                    return _OrderHistoryCard(
                      orderNum: orderNum,
                      date: date,
                      products: products,
                      series: series,
                      pieces: pieces,
                      itemCount: items,
                      revenue: rev,
                      profit: prof,
                      onTap: () async {
                        await Navigator.push(context,
                            MaterialPageRoute(builder: (_) => OrderDetailScreen(orderId: orderId)));
                        _load();
                      },
                    );
                  }),
              ]),
            ),
          ),
        ],
      ),
    );
  }

  Widget _headerStat(String label, String value) {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 14),
      decoration: BoxDecoration(
        color: Colors.white.withOpacity(0.15),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        Text(value, style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w700, fontSize: 15)),
        Text(label,  style: const TextStyle(color: Colors.white70, fontSize: 11)),
      ]),
    );
  }
}

// ── Order history card ────────────────────────────────────────────────────────

class _OrderHistoryCard extends StatelessWidget {
  final int orderNum;
  final DateTime date;
  final String products;
  final int series, pieces, itemCount;
  final double revenue, profit;
  final VoidCallback onTap;

  const _OrderHistoryCard({
    required this.orderNum,
    required this.date,
    required this.products,
    required this.series,
    required this.pieces,
    required this.itemCount,
    required this.revenue,
    required this.profit,
    required this.onTap,
  });

  @override
  Widget build(BuildContext context) {
    final _fmt     = NumberFormat('#,##0.00');
    final _fmtDate = DateFormat('d MMM yyyy');

    return GestureDetector(
      onTap: onTap,
      child: Container(
        margin: const EdgeInsets.only(bottom: 10),
        decoration: AppTheme.cardDecoration,
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            // ── Top bar: order # + date ──────────────────────────────────
            Container(
              padding: const EdgeInsets.fromLTRB(14, 12, 14, 10),
              decoration: BoxDecoration(
                color: AppTheme.indigo50,
                borderRadius: const BorderRadius.vertical(top: Radius.circular(14)),
              ),
              child: Row(children: [
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 3),
                  decoration: BoxDecoration(
                    gradient: AppTheme.primaryGradient,
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text('Order #$orderNum',
                      style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w700, fontSize: 11)),
                ),
                const Spacer(),
                const Icon(Icons.calendar_today_rounded, size: 11, color: AppTheme.textLight),
                const SizedBox(width: 4),
                Text(_fmtDate.format(date),
                    style: const TextStyle(fontSize: 12, color: AppTheme.textMid, fontWeight: FontWeight.w500)),
              ]),
            ),

            // ── Products ─────────────────────────────────────────────────
            Padding(
              padding: const EdgeInsets.fromLTRB(14, 10, 14, 0),
              child: products.isNotEmpty
                  ? Text(products,
                        style: const TextStyle(fontSize: 13, color: AppTheme.textDark, fontWeight: FontWeight.w500),
                        maxLines: 2,
                        overflow: TextOverflow.ellipsis)
                  : const Text('No items',
                        style: TextStyle(fontSize: 13, color: AppTheme.textLight, fontStyle: FontStyle.italic)),
            ),

            // ── Stats row ────────────────────────────────────────────────
            Padding(
              padding: const EdgeInsets.fromLTRB(14, 10, 14, 12),
              child: Row(children: [
                // Series chip
                _chip(Icons.layers_rounded, '$series series', AppTheme.primary, AppTheme.indigo50),
                const SizedBox(width: 6),
                // Pieces chip
                _chip(Icons.straighten_rounded, '$pieces pcs', AppTheme.textMid, AppTheme.background),
                const Spacer(),
                // Revenue
                Text('\$${_fmt.format(revenue)}',
                    style: const TextStyle(fontWeight: FontWeight.w800, color: AppTheme.textDark, fontSize: 14)),
                const SizedBox(width: 8),
                // Profit badge
                Container(
                  padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                  decoration: BoxDecoration(
                    color: AppTheme.success.withOpacity(0.1),
                    borderRadius: BorderRadius.circular(20),
                  ),
                  child: Text('+\$${_fmt.format(profit)}',
                      style: const TextStyle(fontSize: 11, color: AppTheme.success, fontWeight: FontWeight.w600)),
                ),
                const SizedBox(width: 4),
                const Icon(Icons.chevron_right_rounded, size: 16, color: AppTheme.textLight),
              ]),
            ),
          ],
        ),
      ),
    );
  }

  Widget _chip(IconData icon, String label, Color fg, Color bg) {
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
      decoration: BoxDecoration(
        color: bg,
        borderRadius: BorderRadius.circular(8),
        border: Border.all(color: AppTheme.border),
      ),
      child: Row(mainAxisSize: MainAxisSize.min, children: [
        Icon(icon, size: 11, color: fg),
        const SizedBox(width: 4),
        Text(label, style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: fg)),
      ]),
    );
  }
}
