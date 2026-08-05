import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../db/database.dart';
import '../models/restock_log.dart';
import '../theme.dart';
import 'create_restock_screen.dart';

final _fmtDate = DateFormat('d MMM yyyy');

class RestockScreen extends StatefulWidget {
  const RestockScreen({super.key});
  @override
  State<RestockScreen> createState() => _RestockScreenState();
}

class _RestockScreenState extends State<RestockScreen> {
  List<RestockLog> _logs = [];
  bool _loading = false;

  @override
  void initState() { super.initState(); _load(); }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final rows = await DB.query(
        "SELECT rl.*, p.name AS product_name "
        "FROM restock_logs rl "
        "LEFT JOIN products p ON p.id = rl.product_id "
        "ORDER BY rl.arrived ASC, rl.restocked_at DESC",
      );
      if (mounted) setState(() { _logs = rows.map(RestockLog.fromRow).toList(); _loading = false; });
    } catch (e) {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _toggleArrived(RestockLog log) async {
    final newVal = log.arrived ? 0 : 1;
    await DB.execute("UPDATE restock_logs SET arrived = $newVal WHERE id = ${log.id}");
    if (newVal == 1) {
      await DB.execute("UPDATE products SET stock_series = stock_series + ${log.seriesAdded} WHERE id = ${log.productId}");
    } else {
      await DB.execute("UPDATE products SET stock_series = stock_series - ${log.seriesAdded} WHERE id = ${log.productId}");
    }
    _load();
  }

  // ── Delete a single log ────────────────────────────────────────────────────

  Future<void> _delete(RestockLog log) async {
    final name = log.productName ?? 'this restock';
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text('Delete Restock?'),
        content: Text(
          log.arrived
              ? 'Remove "$name"? Stock will be reversed by ${log.seriesAdded} series.'
              : 'Remove "$name" from the pending list?',
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Delete', style: TextStyle(color: AppTheme.danger)),
          ),
        ],
      ),
    );
    if (ok != true || !mounted) return;
    if (log.arrived) {
      await DB.execute(
        "UPDATE products SET stock_series = stock_series - ${log.seriesAdded} WHERE id = ${log.productId}",
      );
    }
    await DB.execute("DELETE FROM restock_logs WHERE id = ${log.id}");
    setState(() => _logs.removeWhere((l) => l.id == log.id));
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('${log.productName ?? 'Restock'} deleted'), backgroundColor: AppTheme.success),
      );
    }
  }

  // ── Clear all in a section ─────────────────────────────────────────────────

  Future<void> _clearSection(bool arrived) async {
    final label = arrived ? 'arrived' : 'pending';
    final toDelete = _logs.where((l) => l.arrived == arrived).toList();
    if (toDelete.isEmpty) return;

    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: Text('Clear all ${arrived ? 'Arrived' : 'Pending'}?'),
        content: Text(
          arrived
              ? 'All ${toDelete.length} arrived restocks will be removed and their stock quantities will be reversed.'
              : 'All ${toDelete.length} pending restocks will be removed.',
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: const Text('Clear All', style: TextStyle(color: AppTheme.danger)),
          ),
        ],
      ),
    );
    if (ok != true || !mounted) return;

    for (final log in toDelete) {
      if (log.arrived) {
        await DB.execute(
          "UPDATE products SET stock_series = stock_series - ${log.seriesAdded} WHERE id = ${log.productId}",
        );
      }
      await DB.execute("DELETE FROM restock_logs WHERE id = ${log.id}");
    }
    _load();
    if (mounted) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(
          content: Text('All $label restocks cleared'),
          backgroundColor: AppTheme.success,
        ),
      );
    }
  }

  @override
  Widget build(BuildContext context) {
    final pending = _logs.where((l) => !l.arrived).toList();
    final arrived = _logs.where((l) => l.arrived).toList();

    return Scaffold(
      backgroundColor: AppTheme.background,
      body: Column(
        children: [
          // ── Header ──────────────────────────────────────────────────
          Container(
            color: Colors.white,
            padding: const EdgeInsets.fromLTRB(24, 20, 20, 20),
            child: Row(
              children: [
                const Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text('Restocks',
                          style: TextStyle(fontSize: 22, fontWeight: FontWeight.w800, color: AppTheme.textDark)),
                      Text('Track incoming stock',
                          style: TextStyle(fontSize: 13, color: AppTheme.textLight)),
                    ],
                  ),
                ),
                FilledButton.icon(
                  onPressed: () async {
                    final result = await Navigator.push(
                      context,
                      MaterialPageRoute(builder: (_) => const CreateRestockScreen()),
                    );
                    if (result == true) _load();
                  },
                  icon: const Icon(Icons.add_rounded, size: 18),
                  label: const Text('New Restock', style: TextStyle(fontWeight: FontWeight.w600)),
                  style: FilledButton.styleFrom(
                    backgroundColor: AppTheme.primary,
                    padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                    shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                  ),
                ),
              ],
            ),
          ),

          // ── Body ────────────────────────────────────────────────────
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator(color: AppTheme.primary))
                : _logs.isEmpty
                    ? const Center(
                        child: Column(
                          mainAxisSize: MainAxisSize.min,
                          children: [
                            Icon(Icons.local_shipping_outlined, size: 48, color: AppTheme.textLight),
                            SizedBox(height: 12),
                            Text('No restock logs yet', style: TextStyle(color: AppTheme.textMid, fontSize: 15)),
                          ],
                        ),
                      )
                    : RefreshIndicator(
                        color: AppTheme.primary,
                        onRefresh: _load,
                        child: ListView(
                          padding: const EdgeInsets.fromLTRB(20, 16, 20, 32),
                          children: [
                            if (pending.isNotEmpty) ...[
                              _SectionLabel(
                                label: 'Pending',
                                count: pending.length,
                                color: AppTheme.warning,
                                onClear: () => _clearSection(false),
                              ),
                              const SizedBox(height: 10),
                              ...pending.map((l) => _LogCard(
                                    log: l,
                                    onToggle: () => _toggleArrived(l),
                                    onDelete: () => _delete(l),
                                  )),
                              const SizedBox(height: 20),
                            ],
                            if (arrived.isNotEmpty) ...[
                              _SectionLabel(
                                label: 'Arrived',
                                count: arrived.length,
                                color: AppTheme.success,
                                onClear: () => _clearSection(true),
                              ),
                              const SizedBox(height: 10),
                              ...arrived.map((l) => _LogCard(
                                    log: l,
                                    onToggle: () => _toggleArrived(l),
                                    onDelete: () => _delete(l),
                                  )),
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

// ── Section label ─────────────────────────────────────────────────────────────

class _SectionLabel extends StatelessWidget {
  final String label;
  final int count;
  final Color color;
  final VoidCallback? onClear;
  const _SectionLabel({required this.label, required this.count, required this.color, this.onClear});

  @override
  Widget build(BuildContext context) {
    return Row(
      children: [
        Container(width: 8, height: 8, decoration: BoxDecoration(color: color, shape: BoxShape.circle)),
        const SizedBox(width: 8),
        Text(label, style: TextStyle(fontWeight: FontWeight.w600, color: color, fontSize: 13)),
        const SizedBox(width: 6),
        Container(
          padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 2),
          decoration: BoxDecoration(color: color.withOpacity(0.1), borderRadius: BorderRadius.circular(20)),
          child: Text('$count', style: TextStyle(fontSize: 11, color: color, fontWeight: FontWeight.w600)),
        ),
        const Spacer(),
        if (onClear != null)
          TextButton.icon(
            icon: const Icon(Icons.delete_sweep_rounded, size: 14),
            label: const Text('Clear all', style: TextStyle(fontSize: 12, fontWeight: FontWeight.w600)),
            style: TextButton.styleFrom(
              foregroundColor: AppTheme.danger,
              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
              minimumSize: Size.zero,
              tapTargetSize: MaterialTapTargetSize.shrinkWrap,
            ),
            onPressed: onClear,
          ),
      ],
    );
  }
}

// ── Log card ──────────────────────────────────────────────────────────────────

class _LogCard extends StatelessWidget {
  final RestockLog log;
  final VoidCallback onToggle;
  final VoidCallback onDelete;
  const _LogCard({required this.log, required this.onToggle, required this.onDelete});

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: const EdgeInsets.only(bottom: 8),
      padding: const EdgeInsets.fromLTRB(14, 12, 10, 12),
      decoration: AppTheme.cardDecoration,
      child: Row(
        children: [
          Container(
            width: 42, height: 42,
            decoration: BoxDecoration(
              color: log.arrived ? AppTheme.success.withOpacity(0.1) : AppTheme.indigo50,
              borderRadius: BorderRadius.circular(12),
            ),
            child: Icon(
              log.arrived ? Icons.check_circle_rounded : Icons.local_shipping_outlined,
              color: log.arrived ? AppTheme.success : AppTheme.primary,
              size: 20,
            ),
          ),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(log.productName ?? 'Removed product',
                    style: const TextStyle(fontWeight: FontWeight.w600, color: AppTheme.textDark, fontSize: 13)),
                const SizedBox(height: 2),
                Text('${log.seriesAdded} series  ·  ${_fmtDate.format(log.restockedAt)}',
                    style: const TextStyle(fontSize: 11, color: AppTheme.textLight)),
              ],
            ),
          ),
          const SizedBox(width: 8),
          // Status toggle
          GestureDetector(
            onTap: onToggle,
            child: Container(
              padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
              decoration: BoxDecoration(
                color: log.arrived ? AppTheme.success.withOpacity(0.08) : AppTheme.warning.withOpacity(0.08),
                borderRadius: BorderRadius.circular(20),
                border: Border.all(
                  color: log.arrived ? AppTheme.success.withOpacity(0.3) : AppTheme.warning.withOpacity(0.3),
                ),
              ),
              child: Text(
                log.arrived ? 'Arrived ✓' : 'Pending',
                style: TextStyle(
                  fontSize: 11,
                  fontWeight: FontWeight.w600,
                  color: log.arrived ? AppTheme.success : AppTheme.warning,
                ),
              ),
            ),
          ),
          const SizedBox(width: 4),
          // Delete button
          IconButton(
            icon: const Icon(Icons.delete_outline_rounded, size: 18, color: AppTheme.danger),
            onPressed: onDelete,
            padding: const EdgeInsets.all(6),
            constraints: const BoxConstraints(minWidth: 32, minHeight: 32),
            tooltip: 'Delete',
          ),
        ],
      ),
    );
  }
}
