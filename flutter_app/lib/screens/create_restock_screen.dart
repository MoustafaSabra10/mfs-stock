import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import '../db/database.dart';
import '../models/product.dart';
import '../theme.dart';

class CreateRestockScreen extends StatefulWidget {
  const CreateRestockScreen({super.key});
  @override
  State<CreateRestockScreen> createState() => _CreateRestockScreenState();
}

class _CreateRestockScreenState extends State<CreateRestockScreen> {
  final _formKey      = GlobalKey<FormState>();
  final _seriesCtrl   = TextEditingController();
  final _notesCtrl    = TextEditingController();

  List<Product> _products = [];
  Product? _selected;
  bool _loading = false;
  bool _saving  = false;

  @override
  void initState() {
    super.initState();
    _loadProducts();
  }

  Future<void> _loadProducts() async {
    setState(() => _loading = true);
    try {
      final rows = await DB.query(
        "SELECT * FROM products WHERE deleted_at IS NULL ORDER BY name",
      );
      setState(() => _products = rows.map(Product.fromRow).toList());
    } finally {
      setState(() => _loading = false);
    }
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;
    if (_selected == null) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Select a product'), backgroundColor: AppTheme.danger),
      );
      return;
    }
    setState(() => _saving = true);
    try {
      final series = int.tryParse(_seriesCtrl.text.trim()) ?? 0;
      final notes  = _notesCtrl.text.trim();

      final notesSql = notes.isEmpty ? 'NULL' : "'${notes.replaceAll("'", "''")}'";
      await DB.execute(
        "INSERT INTO restock_logs (product_id, series_added, notes, restocked_at, arrived, created_at, updated_at) "
        "VALUES (:pid, :s, $notesSql, NOW(), 0, NOW(), NOW())",
        {'pid': _selected!.id.toString(), 's': series.toString()},
      );

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('✅ Restock log added!'), backgroundColor: AppTheme.success),
        );
        Navigator.pop(context, true);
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
      appBar: AppBar(
        title: const Text('New Restock'),
        actions: [
          if (_saving)
            const Padding(
              padding: EdgeInsets.all(16),
              child: SizedBox(width: 20, height: 20,
                  child: CircularProgressIndicator(strokeWidth: 2, color: AppTheme.primary)),
            )
          else
            TextButton(
              onPressed: _save,
              child: const Text('Save',
                  style: TextStyle(color: AppTheme.primary, fontWeight: FontWeight.w700, fontSize: 16)),
            ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator(color: AppTheme.primary))
          : Form(
              key: _formKey,
              child: ListView(
                padding: const EdgeInsets.all(16),
                children: [
                  // Product picker
                  const Text('Product', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: AppTheme.textMid)),
                  const SizedBox(height: 10),
                  Container(
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(12),
                      border: Border.all(color: AppTheme.border),
                    ),
                    child: DropdownButtonHideUnderline(
                      child: DropdownButton<Product>(
                        value: _selected,
                        hint: const Padding(
                          padding: EdgeInsets.symmetric(horizontal: 16),
                          child: Text('Select a product…', style: TextStyle(color: AppTheme.textLight)),
                        ),
                        isExpanded: true,
                        padding: const EdgeInsets.symmetric(horizontal: 16),
                        borderRadius: BorderRadius.circular(12),
                        items: _products.map((p) => DropdownMenuItem(
                          value: p,
                          child: Text('${p.name} (${p.stockSeries} in stock)',
                              style: const TextStyle(color: AppTheme.textDark)),
                        )).toList(),
                        onChanged: (p) => setState(() => _selected = p),
                      ),
                    ),
                  ),

                  const SizedBox(height: 20),

                  // Selected product info
                  if (_selected != null) ...[
                    Container(
                      padding: const EdgeInsets.all(14),
                      decoration: BoxDecoration(
                        color: AppTheme.indigo50,
                        borderRadius: BorderRadius.circular(12),
                        border: Border.all(color: AppTheme.primary.withOpacity(0.2)),
                      ),
                      child: Row(
                        children: [
                          const Icon(Icons.inventory_2_rounded, color: AppTheme.primary, size: 18),
                          const SizedBox(width: 10),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(_selected!.name,
                                    style: const TextStyle(fontWeight: FontWeight.w700, color: AppTheme.primary)),
                                Text('${_selected!.piecesPerSeries} pcs/series · currently ${_selected!.stockSeries} series',
                                    style: const TextStyle(fontSize: 12, color: AppTheme.textMid)),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(height: 20),
                  ],

                  const Text('Series Count', style: TextStyle(fontSize: 13, fontWeight: FontWeight.w600, color: AppTheme.textMid)),
                  const SizedBox(height: 10),
                  TextFormField(
                    controller: _seriesCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Number of series ordered',
                      prefixIcon: Icon(Icons.add_box_outlined),
                    ),
                    keyboardType: TextInputType.number,
                    inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                    validator: (v) {
                      if (v == null || v.isEmpty) return 'Enter series count';
                      if ((int.tryParse(v) ?? 0) <= 0) return 'Must be greater than 0';
                      return null;
                    },
                  ),
                  const SizedBox(height: 16),
                  TextFormField(
                    controller: _notesCtrl,
                    decoration: const InputDecoration(
                      labelText: 'Notes (optional)',
                      prefixIcon: Icon(Icons.notes_rounded),
                    ),
                    maxLines: 2,
                  ),
                  const SizedBox(height: 80),
                ],
              ),
            ),
    );
  }
}
