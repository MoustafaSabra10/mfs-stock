import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../db/database.dart';
import '../theme.dart';
import 'client_detail_screen.dart';

final _fmt = NumberFormat('#,##0.00');

class ClientsScreen extends StatefulWidget {
  const ClientsScreen({super.key});
  @override
  State<ClientsScreen> createState() => _ClientsScreenState();
}

class _ClientsScreenState extends State<ClientsScreen> {
  List<Map<String, String?>> _clients = [];
  bool   _loading = false;
  String _search  = '';

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final rows = await DB.query(
        "SELECT client_name, COUNT(*) AS order_count, "
        "SUM(total_revenue) AS revenue, SUM(profit) AS profit, "
        "MIN(sold_at) AS first_order "
        "FROM orders GROUP BY client_name ORDER BY profit DESC",
      );
      if (mounted) setState(() { _clients = rows; _loading = false; });
    } catch (e) {
      if (mounted) setState(() => _loading = false);
    }
  }

  List<Map<String, String?>> get _filtered => _search.isEmpty
      ? _clients
      : _clients
          .where((c) => (c['client_name'] ?? '')
              .toLowerCase()
              .contains(_search))
          .toList();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      body: Column(
        children: [
          // ── Header ──────────────────────────────────────────────────
          Container(
            color: Colors.white,
            padding: const EdgeInsets.fromLTRB(24, 20, 24, 14),
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                const Text('Clients',
                    style: TextStyle(
                        fontSize: 22,
                        fontWeight: FontWeight.w800,
                        color: AppTheme.textDark)),
                const SizedBox(height: 14),
                TextField(
                  decoration: InputDecoration(
                    hintText: 'Search clients…',
                    prefixIcon: const Icon(Icons.search_rounded,
                        color: AppTheme.textLight, size: 20),
                    contentPadding: const EdgeInsets.symmetric(vertical: 10),
                    filled: true,
                    fillColor: AppTheme.background,
                    border: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(10),
                        borderSide: const BorderSide(color: AppTheme.border)),
                    enabledBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(10),
                        borderSide: const BorderSide(color: AppTheme.border)),
                    focusedBorder: OutlineInputBorder(
                        borderRadius: BorderRadius.circular(10),
                        borderSide: const BorderSide(
                            color: AppTheme.primary, width: 1.5)),
                  ),
                  onChanged: (v) => setState(() => _search = v.toLowerCase()),
                ),
              ],
            ),
          ),

          // ── List ────────────────────────────────────────────────────
          Expanded(
            child: _loading
                ? const Center(
                    child: CircularProgressIndicator(color: AppTheme.primary))
                : _filtered.isEmpty
                    ? Center(
                        child: Column(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            const Icon(Icons.people_outline_rounded,
                                size: 48, color: AppTheme.textLight),
                            const SizedBox(height: 12),
                            Text(
                              _search.isEmpty
                                  ? 'No clients yet'
                                  : 'No results for "$_search"',
                              style: const TextStyle(
                                  color: AppTheme.textMid, fontSize: 15),
                            ),
                          ],
                        ),
                      )
                    : RefreshIndicator(
                        color: AppTheme.primary,
                        onRefresh: _load,
                        child: ListView.separated(
                          padding: const EdgeInsets.fromLTRB(20, 16, 20, 32),
                          itemCount: _filtered.length,
                          separatorBuilder: (_, __) =>
                              const SizedBox(height: 8),
                          itemBuilder: (_, i) {
                            final c       = _filtered[i];
                            final name    = c['client_name'] ?? '';
                            final orders  = int.tryParse(c['order_count'] ?? '0') ?? 0;
                            final revenue = double.tryParse(c['revenue'] ?? '0') ?? 0;
                            final profit  = double.tryParse(c['profit'] ?? '0') ?? 0;

                            return InkWell(
                              borderRadius: BorderRadius.circular(14),
                              onTap: () async {
                                await Navigator.push(
                                  context,
                                  MaterialPageRoute(
                                      builder: (_) =>
                                          ClientDetailScreen(clientName: name)),
                                );
                                _load();
                              },
                              child: Container(
                                padding: const EdgeInsets.symmetric(
                                    horizontal: 16, vertical: 14),
                                decoration: AppTheme.cardDecoration,
                                child: Row(
                                  children: [
                                    // Avatar
                                    Container(
                                      width: 46, height: 46,
                                      decoration: BoxDecoration(
                                        gradient: AppTheme.primaryGradient,
                                        borderRadius: BorderRadius.circular(13),
                                      ),
                                      child: Center(
                                        child: Text(
                                          name.isNotEmpty
                                              ? name[0].toUpperCase()
                                              : '?',
                                          style: const TextStyle(
                                              color: Colors.white,
                                              fontWeight: FontWeight.w800,
                                              fontSize: 19),
                                        ),
                                      ),
                                    ),
                                    const SizedBox(width: 14),
                                    // Name + order count
                                    Expanded(
                                      child: Column(
                                        crossAxisAlignment:
                                            CrossAxisAlignment.start,
                                        children: [
                                          Text(name,
                                              style: const TextStyle(
                                                  fontWeight: FontWeight.w700,
                                                  fontSize: 14,
                                                  color: AppTheme.textDark)),
                                          const SizedBox(height: 2),
                                          Text(
                                              '$orders ${orders == 1 ? 'order' : 'orders'}',
                                              style: const TextStyle(
                                                  fontSize: 12,
                                                  color: AppTheme.textLight)),
                                        ],
                                      ),
                                    ),
                                    // Revenue + profit
                                    Column(
                                      crossAxisAlignment: CrossAxisAlignment.end,
                                      children: [
                                        Text('\$${_fmt.format(revenue)}',
                                            style: const TextStyle(
                                                fontWeight: FontWeight.w700,
                                                color: AppTheme.textDark,
                                                fontSize: 14)),
                                        const SizedBox(height: 3),
                                        Container(
                                          padding: const EdgeInsets.symmetric(
                                              horizontal: 8, vertical: 2),
                                          decoration: BoxDecoration(
                                            color: AppTheme.success.withOpacity(0.1),
                                            borderRadius: BorderRadius.circular(20),
                                          ),
                                          child: Text('+\$${_fmt.format(profit)}',
                                              style: const TextStyle(
                                                  fontSize: 11,
                                                  color: AppTheme.success,
                                                  fontWeight: FontWeight.w600)),
                                        ),
                                      ],
                                    ),
                                    const SizedBox(width: 8),
                                    const Icon(Icons.chevron_right_rounded,
                                        color: AppTheme.textLight, size: 20),
                                  ],
                                ),
                              ),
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
