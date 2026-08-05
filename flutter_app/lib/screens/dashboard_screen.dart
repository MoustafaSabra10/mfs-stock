import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../db/database.dart';
import '../theme.dart';
import '../config.dart';
import 'settings_screen.dart';

final _fmt     = NumberFormat('#,##0.00');
final _fmtDate = DateFormat('d MMM');
final _fmtFull = DateFormat('EEE, d MMM yyyy');

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});
  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  late Future<Map<String, dynamic>> _future;

  @override
  void initState() { super.initState(); _future = _load(); }

  Future<Map<String, dynamic>> _load() async {
    final monthRows = await DB.query(
      "SELECT SUM(total_revenue) AS rev, SUM(profit) AS prof, COUNT(*) AS cnt "
      "FROM orders WHERE MONTH(sold_at)=MONTH(NOW()) AND YEAR(sold_at)=YEAR(NOW())",
    );
    final weekRows = await DB.query(
      "SELECT SUM(total_revenue) AS rev, SUM(profit) AS prof, COUNT(*) AS cnt "
      "FROM orders WHERE sold_at >= DATE_SUB(NOW(), INTERVAL WEEKDAY(NOW()) DAY)",
    );
    final yearRows = await DB.query(
      "SELECT SUM(total_revenue) AS rev, SUM(profit) AS prof, COUNT(*) AS cnt "
      "FROM orders WHERE YEAR(sold_at) = YEAR(NOW())",
    );
    final allRows = await DB.query(
      "SELECT SUM(total_revenue) AS rev, SUM(profit) AS prof, COUNT(*) AS cnt FROM orders",
    );
    final lowRows = await DB.query(
      "SELECT name, stock_series FROM products "
      "WHERE stock_series <= :thresh AND deleted_at IS NULL ORDER BY stock_series ASC",
      {'thresh': AppConfig.lowStockThresh},
    );
    final recentRows = await DB.query(
      "SELECT o.id, o.client_name, o.total_revenue, o.profit, o.sold_at, "
      "GROUP_CONCAT(p.name ORDER BY p.name SEPARATOR ', ') AS products "
      "FROM orders o "
      "LEFT JOIN order_items oi ON oi.order_id = o.id "
      "LEFT JOIN products p ON p.id = oi.product_id "
      "GROUP BY o.id ORDER BY o.sold_at DESC LIMIT 8",
    );

    double rv(List<Map<String, String?>> r) => double.tryParse(r.first['rev']  ?? '0') ?? 0;
    double pr(List<Map<String, String?>> r) => double.tryParse(r.first['prof'] ?? '0') ?? 0;
    int    cn(List<Map<String, String?>> r) => int.tryParse(r.first['cnt']     ?? '0') ?? 0;

    return {
      'month':  {'rev': rv(monthRows), 'prof': pr(monthRows), 'cnt': cn(monthRows)},
      'week':   {'rev': rv(weekRows),  'prof': pr(weekRows),  'cnt': cn(weekRows)},
      'year':   {'rev': rv(yearRows),  'prof': pr(yearRows),  'cnt': cn(yearRows)},
      'all':    {'rev': rv(allRows),   'prof': pr(allRows),   'cnt': cn(allRows)},
      'low':    lowRows,
      'recent': recentRows,
    };
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      body: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          _PageHeader(
            onRefresh: () => setState(() => _future = _load()),
            onSettings: () => Navigator.push(context,
                MaterialPageRoute(builder: (_) => const SettingsScreen())),
          ),
          Expanded(
            child: RefreshIndicator(
              color: AppTheme.primary,
              onRefresh: () async => setState(() => _future = _load()),
              child: FutureBuilder<Map<String, dynamic>>(
                future: _future,
                builder: (ctx, snap) {
                  if (snap.connectionState == ConnectionState.waiting) {
                    return const Center(child: CircularProgressIndicator(color: AppTheme.primary));
                  }
                  if (snap.hasError) {
                    return _ErrorState(error: snap.error.toString(),
                        onRetry: () => setState(() => _future = _load()));
                  }
                  final d = snap.data!;
                  return ListView(
                    padding: const EdgeInsets.fromLTRB(16, 16, 16, 32),
                    children: [
                      _StatsGrid(
                      month: d['month'] as Map<String, dynamic>,
                      week:  d['week']  as Map<String, dynamic>,
                      year:  (d['year'] ?? {'rev': 0.0, 'prof': 0.0, 'cnt': 0}) as Map<String, dynamic>,
                      all:   d['all']   as Map<String, dynamic>,
                    ),
                      const SizedBox(height: 20),
                      if ((d['low'] as List).isNotEmpty) ...[
                        _LowStockCard(items: d['low'] as List<Map<String, String?>>),
                        const SizedBox(height: 20),
                      ],
                      const _SectionHeader(title: 'Recent Orders'),
                      const SizedBox(height: 10),
                      _RecentOrders(rows: d['recent'] as List<Map<String, String?>>),
                    ],
                  );
                },
              ),
            ),
          ),
        ],
      ),
    );
  }
}

// ── Page header ───────────────────────────────────────────────────────────────

class _PageHeader extends StatelessWidget {
  final VoidCallback onRefresh;
  final VoidCallback onSettings;
  const _PageHeader({required this.onRefresh, required this.onSettings});

  @override
  Widget build(BuildContext context) {
    return Container(
      color: Colors.white,
      padding: const EdgeInsets.fromLTRB(16, 14, 4, 14),
      child: Row(
        children: [
          Container(
            width: 36, height: 36,
            decoration: BoxDecoration(
              gradient: AppTheme.primaryGradient,
              borderRadius: BorderRadius.circular(10),
            ),
            child: const Center(
              child: Text('M', style: TextStyle(color: Colors.white, fontWeight: FontWeight.w800, fontSize: 17)),
            ),
          ),
          const SizedBox(width: 10),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(AppConfig.shopName,
                    style: const TextStyle(fontSize: 15, fontWeight: FontWeight.w800,
                        color: AppTheme.textDark, letterSpacing: -0.3)),
                Text(_fmtFull.format(DateTime.now()),
                    style: const TextStyle(fontSize: 11, color: AppTheme.textLight)),
              ],
            ),
          ),
          IconButton(
            icon: const Icon(Icons.refresh_rounded, color: AppTheme.textMid, size: 20),
            onPressed: onRefresh, tooltip: 'Refresh',
          ),
          IconButton(
            icon: const Icon(Icons.settings_outlined, color: AppTheme.textMid, size: 20),
            onPressed: onSettings, tooltip: 'Settings',
          ),
        ],
      ),
    );
  }
}

// ── Stats grid — compact period cards ─────────────────────────────────────────

class _StatsGrid extends StatelessWidget {
  final Map<String, dynamic> month, week, year, all;
  const _StatsGrid({required this.month, required this.week, required this.year, required this.all});

  @override
  Widget build(BuildContext context) {
    return Column(
      children: [
        _periodCard('This Month', month, AppTheme.primary),
        const SizedBox(height: 10),
        _periodCard('This Week',  week,  AppTheme.secondary),
        const SizedBox(height: 10),
        _periodCard('This Year',  year,  AppTheme.warning),
        const SizedBox(height: 10),
        _periodCard('All Time',   all,   AppTheme.success),
      ],
    );
  }

  Widget _periodCard(String label, Map<String, dynamic> data, Color accent) {
    return Container(
      padding: const EdgeInsets.fromLTRB(16, 14, 16, 16),
      decoration: AppTheme.cardDecoration,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(children: [
            Container(
              width: 3, height: 13,
              decoration: BoxDecoration(color: accent, borderRadius: BorderRadius.circular(2)),
            ),
            const SizedBox(width: 8),
            Text(label.toUpperCase(),
                style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w700,
                    color: AppTheme.textLight, letterSpacing: 1.0)),
          ]),
          const SizedBox(height: 14),
          IntrinsicHeight(
            child: Row(
              children: [
                _MiniStat(label: 'Revenue', value: '\$${_fmt.format(data['rev'] as double)}', color: accent),
                VerticalDivider(color: AppTheme.border, width: 1, thickness: 1),
                _MiniStat(label: 'Profit', value: '\$${_fmt.format(data['prof'] as double)}', color: AppTheme.success),
                VerticalDivider(color: AppTheme.border, width: 1, thickness: 1),
                _MiniStat(label: 'Orders', value: '${data['cnt'] as int}', color: AppTheme.textMid),
              ],
            ),
          ),
        ],
      ),
    );
  }
}

class _MiniStat extends StatelessWidget {
  final String label, value;
  final Color color;
  const _MiniStat({required this.label, required this.value, required this.color});

  @override
  Widget build(BuildContext context) {
    return Expanded(
      child: Column(
        children: [
          Text(value,
              style: TextStyle(fontSize: 14, fontWeight: FontWeight.w800, color: color),
              maxLines: 1, overflow: TextOverflow.ellipsis, textAlign: TextAlign.center),
          const SizedBox(height: 3),
          Text(label,
              style: const TextStyle(fontSize: 10, color: AppTheme.textLight),
              textAlign: TextAlign.center),
        ],
      ),
    );
  }
}

// ── Low stock card ────────────────────────────────────────────────────────────

class _LowStockCard extends StatelessWidget {
  final List<Map<String, String?>> items;
  const _LowStockCard({required this.items});

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: const Color(0xFFFFF7ED),
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: const Color(0xFFFED7AA)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          const Row(children: [
            Icon(Icons.warning_amber_rounded, color: AppTheme.warning, size: 17),
            SizedBox(width: 7),
            Text('Low Stock Alert',
                style: TextStyle(fontWeight: FontWeight.w700,
                    color: Color(0xFF92400E), fontSize: 13)),
          ]),
          const SizedBox(height: 10),
          ...items.map((r) => Padding(
            padding: const EdgeInsets.only(bottom: 6),
            child: Row(children: [
              const Icon(Icons.circle, size: 5, color: Color(0xFFD97706)),
              const SizedBox(width: 8),
              Expanded(child: Text(r['name'] ?? '',
                  style: const TextStyle(color: Color(0xFF78350F), fontSize: 12))),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
                decoration: BoxDecoration(
                  color: const Color(0xFFFEF3C7),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Text('${r['stock_series']} left',
                    style: const TextStyle(fontSize: 10, fontWeight: FontWeight.w600,
                        color: Color(0xFF92400E))),
              ),
            ]),
          )),
        ],
      ),
    );
  }
}

// ── Recent orders ─────────────────────────────────────────────────────────────

class _RecentOrders extends StatelessWidget {
  final List<Map<String, String?>> rows;
  const _RecentOrders({required this.rows});

  @override
  Widget build(BuildContext context) {
    if (rows.isEmpty) {
      return Container(
        padding: const EdgeInsets.all(32),
        decoration: AppTheme.cardDecoration,
        child: const Center(
          child: Text('No orders yet', style: TextStyle(color: AppTheme.textLight, fontSize: 14)),
        ),
      );
    }
    return Column(
      children: rows.map((r) {
        final date   = DateTime.tryParse(r['sold_at'] ?? '') ?? DateTime.now();
        final profit = double.tryParse(r['profit'] ?? '0') ?? 0;
        final rev    = double.tryParse(r['total_revenue'] ?? '0') ?? 0;
        final name   = r['client_name'] ?? '';
        return Container(
          margin: const EdgeInsets.only(bottom: 8),
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 11),
          decoration: AppTheme.cardDecoration,
          child: Row(children: [
            _Avatar(name: name),
            const SizedBox(width: 11),
            Expanded(
              child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                Text(name, style: const TextStyle(
                    fontWeight: FontWeight.w600, color: AppTheme.textDark, fontSize: 13)),
                Text(
                  '${_fmtDate.format(date)}  ·  ${r['products'] ?? ''}',
                  style: const TextStyle(fontSize: 11, color: AppTheme.textLight),
                  maxLines: 1, overflow: TextOverflow.ellipsis,
                ),
              ]),
            ),
            const SizedBox(width: 8),
            Column(crossAxisAlignment: CrossAxisAlignment.end, children: [
              Text('\$${_fmt.format(rev)}',
                  style: const TextStyle(
                      fontWeight: FontWeight.w700, color: AppTheme.textDark, fontSize: 13)),
              Text('+\$${_fmt.format(profit)}',
                  style: const TextStyle(
                      fontSize: 11, color: AppTheme.success, fontWeight: FontWeight.w600)),
            ]),
          ]),
        );
      }).toList(),
    );
  }
}

// ── Shared widgets ────────────────────────────────────────────────────────────

class _SectionHeader extends StatelessWidget {
  final String title;
  const _SectionHeader({required this.title});

  @override
  Widget build(BuildContext context) {
    return Text(title,
        style: const TextStyle(fontSize: 12, fontWeight: FontWeight.w600,
            color: AppTheme.textMid, letterSpacing: 0.3));
  }
}

class _Avatar extends StatelessWidget {
  final String name;
  const _Avatar({required this.name});

  @override
  Widget build(BuildContext context) {
    return Container(
      width: 36, height: 36,
      decoration: BoxDecoration(
        gradient: AppTheme.primaryGradient,
        borderRadius: BorderRadius.circular(10),
      ),
      child: Center(
        child: Text(
          name.isNotEmpty ? name[0].toUpperCase() : '?',
          style: const TextStyle(color: Colors.white, fontWeight: FontWeight.w700, fontSize: 14),
        ),
      ),
    );
  }
}

class _ErrorState extends StatelessWidget {
  final String error;
  final VoidCallback onRetry;
  const _ErrorState({required this.error, required this.onRetry});

  @override
  Widget build(BuildContext context) {
    return Center(
      child: Padding(
        padding: const EdgeInsets.all(32),
        child: Column(
          mainAxisSize: MainAxisSize.min,
          children: [
            const Icon(Icons.wifi_off_rounded, size: 48, color: AppTheme.textLight),
            const SizedBox(height: 16),
            const Text('Connection failed',
                style: TextStyle(fontWeight: FontWeight.w600, color: AppTheme.textDark, fontSize: 16)),
            const SizedBox(height: 6),
            Text(error,
                style: const TextStyle(color: AppTheme.textMid, fontSize: 13),
                textAlign: TextAlign.center),
            const SizedBox(height: 20),
            ElevatedButton.icon(
              onPressed: onRetry,
              icon: const Icon(Icons.refresh_rounded),
              label: const Text('Retry'),
            ),
          ],
        ),
      ),
    );
  }
}
