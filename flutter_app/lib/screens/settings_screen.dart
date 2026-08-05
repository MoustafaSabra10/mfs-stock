import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../db/database.dart';
import '../theme.dart';

class SettingsScreen extends StatefulWidget {
  const SettingsScreen({super.key});
  @override
  State<SettingsScreen> createState() => _SettingsScreenState();
}

class _SettingsScreenState extends State<SettingsScreen> {
  final _formKey      = GlobalKey<FormState>();
  final _shopNameCtrl = TextEditingController();
  final _lbpRateCtrl  = TextEditingController();
  final _lowStockCtrl = TextEditingController();

  bool _loading = true;
  bool _saving  = false;

  @override
  void initState() {
    super.initState();
    _load();
  }

  @override
  void dispose() {
    _shopNameCtrl.dispose();
    _lbpRateCtrl.dispose();
    _lowStockCtrl.dispose();
    super.dispose();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    try {
      final rows = await DB.query("SELECT `key`, `value` FROM settings");
      final map  = {for (final r in rows) r['key']!: r['value'] ?? ''};
      _shopNameCtrl.text = map['shop_name']       ?? 'MFS';
      _lbpRateCtrl.text  = map['lbp_rate']        ?? '89500';
      _lowStockCtrl.text = map['low_stock_alert'] ?? '5';
    } finally {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _setSetting(String key, String value) async {
    final esc = value.replaceAll("'", "''");
    await DB.execute(
      "INSERT INTO settings (`key`, `value`, created_at, updated_at) "
      "VALUES ('$key', '$esc', NOW(), NOW()) "
      "ON DUPLICATE KEY UPDATE `value` = '$esc', updated_at = NOW()",
    );
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => _saving = true);
    try {
      await _setSetting('shop_name',       _shopNameCtrl.text.trim());
      await _setSetting('lbp_rate',        _lbpRateCtrl.text.trim());
      await _setSetting('low_stock_alert', _lowStockCtrl.text.trim());
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(
            content: Text('Settings saved'),
            backgroundColor: AppTheme.success,
          ),
        );
      }
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Error: $e'), backgroundColor: AppTheme.danger),
        );
      }
    } finally {
      if (mounted) setState(() => _saving = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      body: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          // ── Header ────────────────────────────────────────────────────
          Container(
            color: Colors.white,
            padding: const EdgeInsets.fromLTRB(4, 20, 20, 20),
            child: Row(
              children: [
                IconButton(
                  icon: const Icon(Icons.arrow_back_ios_new_rounded,
                      color: AppTheme.textMid, size: 20),
                  onPressed: () => Navigator.pop(context),
                  tooltip: 'Back',
                ),
                const Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text('Settings',
                          style: TextStyle(
                              fontSize: 22,
                              fontWeight: FontWeight.w800,
                              color: AppTheme.textDark)),
                      Text('Manage shop preferences',
                          style: TextStyle(fontSize: 13, color: AppTheme.textLight)),
                    ],
                  ),
                ),
                if (_saving)
                  const SizedBox(
                      width: 20, height: 20,
                      child: CircularProgressIndicator(strokeWidth: 2, color: AppTheme.primary))
                else
                  FilledButton(
                    onPressed: _save,
                    style: FilledButton.styleFrom(
                      backgroundColor: AppTheme.primary,
                      padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 12),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
                    ),
                    child: const Text('Save Changes',
                        style: TextStyle(fontWeight: FontWeight.w600)),
                  ),
              ],
            ),
          ),

          // ── Body ──────────────────────────────────────────────────────
          Expanded(
            child: _loading
                ? const Center(child: CircularProgressIndicator(color: AppTheme.primary))
                : Form(
                    key: _formKey,
                    child: ListView(
                      padding: const EdgeInsets.all(24),
                      children: [
                        // Shop section
                        _SettingsCard(
                          icon: Icons.store_outlined,
                          title: 'Shop',
                          subtitle: 'Your business name',
                          child: TextFormField(
                            controller: _shopNameCtrl,
                            decoration: const InputDecoration(labelText: 'Shop Name'),
                            textCapitalization: TextCapitalization.words,
                            validator: (v) =>
                                (v == null || v.trim().isEmpty) ? 'Required' : null,
                          ),
                        ),
                        const SizedBox(height: 16),

                        // Currency section
                        _SettingsCard(
                          icon: Icons.currency_exchange_rounded,
                          title: 'Currency',
                          subtitle: 'USD to Lebanese Pound rate',
                          child: Column(
                            children: [
                              TextFormField(
                                controller: _lbpRateCtrl,
                                decoration: const InputDecoration(
                                  labelText: 'Exchange Rate (1 USD = ? L.L)',
                                  prefixText: '₤  ',
                                ),
                                keyboardType: TextInputType.number,
                                inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                                validator: (v) =>
                                    (v == null || v.isEmpty) ? 'Required' : null,
                              ),
                              AnimatedBuilder(
                                animation: _lbpRateCtrl,
                                builder: (_, __) {
                                  final rate = int.tryParse(_lbpRateCtrl.text) ?? 0;
                                  if (rate == 0) return const SizedBox.shrink();
                                  return Padding(
                                    padding: const EdgeInsets.only(top: 10),
                                    child: Container(
                                      padding: const EdgeInsets.symmetric(
                                          horizontal: 14, vertical: 10),
                                      decoration: BoxDecoration(
                                        color: AppTheme.indigo50,
                                        borderRadius: BorderRadius.circular(8),
                                      ),
                                      child: Row(
                                        children: [
                                          const Icon(Icons.info_outline_rounded,
                                              size: 15, color: AppTheme.primary),
                                          const SizedBox(width: 8),
                                          Text(
                                            '1 USD = ${_fmtNum(rate)} L.L',
                                            style: const TextStyle(
                                                fontSize: 13,
                                                color: AppTheme.primary,
                                                fontWeight: FontWeight.w500),
                                          ),
                                        ],
                                      ),
                                    ),
                                  );
                                },
                              ),
                            ],
                          ),
                        ),
                        const SizedBox(height: 16),

                        // Stock alerts section
                        _SettingsCard(
                          icon: Icons.warning_amber_rounded,
                          title: 'Stock Alerts',
                          subtitle: 'Warn when stock falls below this level',
                          child: TextFormField(
                            controller: _lowStockCtrl,
                            decoration: const InputDecoration(
                              labelText: 'Low Stock Threshold (series)',
                              hintText: 'e.g. 5',
                            ),
                            keyboardType: TextInputType.number,
                            inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                            validator: (v) =>
                                (v == null || v.isEmpty) ? 'Required' : null,
                          ),
                        ),
                        const SizedBox(height: 40),
                      ],
                    ),
                  ),
          ),
        ],
      ),
    );
  }

  String _fmtNum(int n) {
    final s   = n.toString();
    final buf = StringBuffer();
    for (int i = 0; i < s.length; i++) {
      if (i > 0 && (s.length - i) % 3 == 0) buf.write(',');
      buf.write(s[i]);
    }
    return buf.toString();
  }
}

// ── Settings Card ─────────────────────────────────────────────────────────────

class _SettingsCard extends StatelessWidget {
  final IconData icon;
  final String title;
  final String subtitle;
  final Widget child;

  const _SettingsCard({
    required this.icon,
    required this.title,
    required this.subtitle,
    required this.child,
  });

  @override
  Widget build(BuildContext context) {
    return Container(
      padding: const EdgeInsets.all(20),
      decoration: AppTheme.cardDecoration,
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                width: 36,
                height: 36,
                decoration: BoxDecoration(
                  color: AppTheme.indigo50,
                  borderRadius: BorderRadius.circular(9),
                ),
                child: Icon(icon, size: 18, color: AppTheme.primary),
              ),
              const SizedBox(width: 12),
              Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(title,
                      style: const TextStyle(
                          fontWeight: FontWeight.w700,
                          fontSize: 14,
                          color: AppTheme.textDark)),
                  Text(subtitle,
                      style: const TextStyle(fontSize: 12, color: AppTheme.textLight)),
                ],
              ),
            ],
          ),
          const SizedBox(height: 16),
          const Divider(color: AppTheme.border, height: 1),
          const SizedBox(height: 16),
          child,
        ],
      ),
    );
  }
}
