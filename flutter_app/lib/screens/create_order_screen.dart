import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../db/database.dart';
import '../models/product.dart';
import '../theme.dart';

final _fmt = NumberFormat('#,##0.00');

class _OrderLine {
  final Product product;
  int series;
  _OrderLine({required this.product, this.series = 1});

  double get revenue => product.revenuePerSeries * series;
  double get cost    => product.costPerSeriesVal * series;
  double get profit  => revenue - cost;
}

class CreateOrderScreen extends StatefulWidget {
  const CreateOrderScreen({super.key});
  @override
  State<CreateOrderScreen> createState() => _CreateOrderScreenState();
}

class _CreateOrderScreenState extends State<CreateOrderScreen> {
  final _clientCtrl = TextEditingController();
  final _formKey    = GlobalKey<FormState>();
  List<Product> _products    = [];
  List<String>  _clientNames = [];
  final List<_OrderLine> _lines = [];
  bool _loading = false;
  bool _saving  = false;

  @override
  void initState() {
    super.initState();
    _loadProducts();
    _loadClientNames();
  }

  @override
  void dispose() {
    _clientCtrl.dispose();
    super.dispose();
  }

  Future<void> _loadProducts() async {
    setState(() => _loading = true);
    try {
      final rows = await DB.query(
        "SELECT * FROM products WHERE stock_series > 0 AND deleted_at IS NULL ORDER BY name",
      );
      if (mounted) setState(() { _products = rows.map(Product.fromRow).toList(); _loading = false; });
    } catch (e) {
      if (mounted) setState(() => _loading = false);
    }
  }

  Future<void> _loadClientNames() async {
    try {
      final rows = await DB.query(
        "SELECT DISTINCT client_name FROM orders ORDER BY client_name",
      );
      if (mounted) {
        setState(() {
          _clientNames = rows
              .map((r) => r['client_name'] ?? '')
              .where((n) => n.isNotEmpty)
              .toList();
        });
      }
    } catch (_) {}
  }

  double get _totalRevenue => _lines.fold(0, (s, l) => s + l.revenue);
  double get _totalCost    => _lines.fold(0, (s, l) => s + l.cost);
  double get _totalProfit  => _totalRevenue - _totalCost;

  void _addProduct(Product p) {
    if (_lines.any((l) => l.product.id == p.id)) return;
    setState(() => _lines.add(_OrderLine(product: p)));
  }

  void _removeLine(int idx) => setState(() => _lines.removeAt(idx));

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;
    if (_lines.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Add at least one product'), backgroundColor: AppTheme.danger),
      );
      return;
    }
    for (final l in _lines) {
      if (l.series > l.product.stockSeries) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text('${l.product.name}: only ${l.product.stockSeries} series in stock'),
            backgroundColor: AppTheme.danger,
          ),
        );
        return;
      }
    }

    setState(() => _saving = true);
    try {
      final clientSafe = _clientCtrl.text.trim().replaceAll("'", "''");
      final orderId = await DB.insertGetId(
        "INSERT INTO orders (client_name, total_revenue, total_cost, profit, sold_at, created_at, updated_at) "
        "VALUES ('$clientSafe', $_totalRevenue, $_totalCost, $_totalProfit, NOW(), NOW(), NOW())",
      );

      for (final line in _lines) {
        final piecesSold = line.series * line.product.piecesPerSeries;
        await DB.execute(
          "INSERT INTO order_items "
          "(order_id, product_id, series_sold, pieces_sold, sell_per_piece, total_revenue, total_cost, profit, created_at, updated_at) "
          "VALUES ($orderId, ${line.product.id}, ${line.series}, $piecesSold, "
          "${line.product.sellPerPiece}, ${line.revenue}, ${line.cost}, ${line.profit}, NOW(), NOW())",
        );
        await DB.execute(
          "UPDATE products SET stock_series = stock_series - ${line.series} WHERE id = ${line.product.id}",
        );
      }

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          const SnackBar(content: Text('Order saved!'), backgroundColor: AppTheme.success),
        );
        Navigator.pop(context);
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
        title: const Text('New Order'),
        actions: [
          if (_saving)
            const Padding(
              padding: EdgeInsets.all(16),
              child: SizedBox(
                width: 20, height: 20,
                child: CircularProgressIndicator(strokeWidth: 2, color: AppTheme.primary),
              ),
            )
          else
            TextButton(
              onPressed: _save,
              child: const Text('Save',
                  style: TextStyle(
                      color: AppTheme.primary, fontWeight: FontWeight.w700, fontSize: 16)),
            ),
        ],
      ),
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            // ── Client name with autocomplete ──────────────────────────
            _ClientAutocomplete(
              controller: _clientCtrl,
              suggestions: _clientNames,
            ),
            const SizedBox(height: 20),

            // ── Products section ───────────────────────────────────────
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                const Text('Products',
                    style: TextStyle(
                        fontWeight: FontWeight.w700, fontSize: 15, color: AppTheme.textDark)),
                TextButton.icon(
                  icon: const Icon(Icons.add_rounded, size: 18),
                  label: const Text('Add'),
                  style: TextButton.styleFrom(foregroundColor: AppTheme.primary),
                  onPressed: _loading ? null : _showProductPicker,
                ),
              ],
            ),

            if (_loading)
              const Center(
                child: Padding(
                  padding: EdgeInsets.all(16),
                  child: CircularProgressIndicator(color: AppTheme.primary),
                ),
              )
            else if (_lines.isEmpty)
              Container(
                padding: const EdgeInsets.all(24),
                decoration: BoxDecoration(
                  color: Colors.white,
                  borderRadius: BorderRadius.circular(14),
                  border: Border.all(color: AppTheme.border),
                ),
                child: const Center(
                  child: Text('Tap "Add" to select products',
                      style: TextStyle(color: AppTheme.textMid)),
                ),
              )
            else
              ..._lines.asMap().entries.map((e) => _lineCard(e.key, e.value)),

            if (_lines.isNotEmpty) ...[
              const SizedBox(height: 16),
              _totalsCard(),
            ],
            const SizedBox(height: 80),
          ],
        ),
      ),
    );
  }

  Widget _lineCard(int idx, _OrderLine line) {
    return Container(
      margin: const EdgeInsets.only(bottom: 10),
      padding: const EdgeInsets.all(14),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AppTheme.border),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Expanded(
                child: Text(line.product.name,
                    style: const TextStyle(
                        fontWeight: FontWeight.w700, color: AppTheme.textDark)),
              ),
              IconButton(
                icon: const Icon(Icons.close_rounded, size: 18, color: AppTheme.textLight),
                onPressed: () => _removeLine(idx),
                padding: EdgeInsets.zero,
                constraints: const BoxConstraints(),
              ),
            ],
          ),
          Text(
            '${line.product.piecesPerSeries} pcs/series · ${line.product.stockSeries} in stock',
            style: const TextStyle(fontSize: 12, color: AppTheme.textMid),
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              const Text('Series:', style: TextStyle(color: AppTheme.textMid, fontSize: 13)),
              const SizedBox(width: 12),
              IconButton(
                icon: const Icon(Icons.remove_circle_outline_rounded, color: AppTheme.primary),
                onPressed: line.series > 1 ? () => setState(() => line.series--) : null,
              ),
              Text('${line.series}',
                  style: const TextStyle(
                      fontSize: 18, fontWeight: FontWeight.w700, color: AppTheme.textDark)),
              IconButton(
                icon: const Icon(Icons.add_circle_outline_rounded, color: AppTheme.primary),
                onPressed: line.series < line.product.stockSeries
                    ? () => setState(() => line.series++)
                    : null,
              ),
              const Spacer(),
              Text('\$${_fmt.format(line.revenue)}',
                  style: const TextStyle(fontWeight: FontWeight.w700, color: AppTheme.textDark)),
            ],
          ),
        ],
      ),
    );
  }

  Widget _totalsCard() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: AppTheme.border),
      ),
      child: Column(
        children: [
          _totalRow('Revenue', '\$${_fmt.format(_totalRevenue)}', AppTheme.textDark),
          const SizedBox(height: 6),
          _totalRow('Cost', '\$${_fmt.format(_totalCost)}', AppTheme.textMid),
          const Divider(height: 16),
          Row(
            mainAxisAlignment: MainAxisAlignment.spaceBetween,
            children: [
              const Text('Profit',
                  style: TextStyle(fontWeight: FontWeight.w700, fontSize: 15)),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 4),
                decoration: BoxDecoration(
                  color: AppTheme.success.withOpacity(0.1),
                  borderRadius: BorderRadius.circular(20),
                ),
                child: Text('+\$${_fmt.format(_totalProfit)}',
                    style: const TextStyle(
                        color: AppTheme.success, fontWeight: FontWeight.w700, fontSize: 15)),
              ),
            ],
          ),
        ],
      ),
    );
  }

  Widget _totalRow(String label, String value, Color color) {
    return Row(
      mainAxisAlignment: MainAxisAlignment.spaceBetween,
      children: [
        Text(label, style: const TextStyle(color: AppTheme.textMid)),
        Text(value, style: TextStyle(fontWeight: FontWeight.w600, color: color)),
      ],
    );
  }

  void _showProductPicker() {
    showModalBottomSheet(
      context: context,
      isScrollControlled: true,
      backgroundColor: Colors.white,
      shape: const RoundedRectangleBorder(
        borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
      ),
      builder: (ctx) {
        final available =
            _products.where((p) => !_lines.any((l) => l.product.id == p.id)).toList();
        return DraggableScrollableSheet(
          expand: false,
          initialChildSize: 0.6,
          maxChildSize: 0.9,
          builder: (_, ctrl) => Column(
            children: [
              Container(
                margin: const EdgeInsets.only(top: 12, bottom: 8),
                width: 40, height: 4,
                decoration: BoxDecoration(
                    color: AppTheme.border, borderRadius: BorderRadius.circular(2)),
              ),
              const Padding(
                padding: EdgeInsets.fromLTRB(20, 0, 20, 12),
                child: Align(
                  alignment: Alignment.centerLeft,
                  child: Text('Select Product',
                      style: TextStyle(
                          fontWeight: FontWeight.w700, fontSize: 16, color: AppTheme.textDark)),
                ),
              ),
              Expanded(
                child: available.isEmpty
                    ? const Center(
                        child: Text('All products added',
                            style: TextStyle(color: AppTheme.textMid)))
                    : ListView.separated(
                        controller: ctrl,
                        padding: const EdgeInsets.fromLTRB(16, 0, 16, 24),
                        itemCount: available.length,
                        separatorBuilder: (_, __) => const SizedBox(height: 8),
                        itemBuilder: (_, i) {
                          final p = available[i];
                          return ListTile(
                            shape: RoundedRectangleBorder(
                              borderRadius: BorderRadius.circular(12),
                              side: const BorderSide(color: AppTheme.border),
                            ),
                            tileColor: Colors.white,
                            title: Text(p.name,
                                style: const TextStyle(fontWeight: FontWeight.w600)),
                            subtitle: Text(
                                '${p.stockSeries} series · \$${_fmt.format(p.revenuePerSeries)}/series'),
                            trailing: const Icon(Icons.add_circle_rounded,
                                color: AppTheme.primary),
                            onTap: () {
                              _addProduct(p);
                              Navigator.pop(ctx);
                            },
                          );
                        },
                      ),
              ),
            ],
          ),
        );
      },
    );
  }
}

// ── Client name autocomplete field ────────────────────────────────────────────

class _ClientAutocomplete extends StatefulWidget {
  final TextEditingController controller;
  final List<String> suggestions;

  const _ClientAutocomplete({
    required this.controller,
    required this.suggestions,
  });

  @override
  State<_ClientAutocomplete> createState() => _ClientAutocompleteState();
}

class _ClientAutocompleteState extends State<_ClientAutocomplete> {
  // Guard: add the sync listener only once per widget instance
  bool _listenerAttached = false;

  @override
  Widget build(BuildContext context) {
    return Autocomplete<String>(
      optionsBuilder: (TextEditingValue tv) {
        if (tv.text.isEmpty) return const Iterable.empty();
        final q = tv.text.toLowerCase();
        return widget.suggestions.where((n) => n.toLowerCase().contains(q));
      },
      onSelected: (String selection) {
        widget.controller.text = selection;
      },
      fieldViewBuilder: (context, fieldController, focusNode, onFieldSubmitted) {
        // fieldController is the same instance on every rebuild — attach once
        if (!_listenerAttached) {
          _listenerAttached = true;
          fieldController.addListener(() {
            widget.controller.text = fieldController.text;
          });
        }
        return TextFormField(
          controller: fieldController,
          focusNode: focusNode,
          decoration: InputDecoration(
            labelText: 'Client Name',
            prefixIcon: const Icon(Icons.person_outline_rounded),
            suffixIcon: widget.suggestions.isNotEmpty
                ? const Icon(Icons.expand_more_rounded, color: AppTheme.textLight, size: 18)
                : null,
            hintText: widget.suggestions.isNotEmpty
                ? 'Type or pick an existing client'
                : 'Enter client name',
          ),
          validator: (v) => (v == null || v.trim().isEmpty) ? 'Enter client name' : null,
          textCapitalization: TextCapitalization.words,
          onFieldSubmitted: (_) => onFieldSubmitted(),
        );
      },
      optionsViewBuilder: (context, onSelected, options) {
        return Align(
          alignment: Alignment.topLeft,
          child: Material(
            elevation: 4,
            borderRadius: BorderRadius.circular(12),
            color: Colors.white,
            child: ConstrainedBox(
              constraints: const BoxConstraints(maxWidth: 400, maxHeight: 220),
              child: ListView.builder(
                padding: const EdgeInsets.symmetric(vertical: 6),
                shrinkWrap: true,
                itemCount: options.length,
                itemBuilder: (context, index) {
                  final option = options.elementAt(index);
                  return InkWell(
                    onTap: () => onSelected(option),
                    borderRadius: BorderRadius.circular(8),
                    child: Padding(
                      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12),
                      child: Row(
                        children: [
                          Container(
                            width: 30, height: 30,
                            decoration: BoxDecoration(
                              gradient: AppTheme.primaryGradient,
                              borderRadius: BorderRadius.circular(8),
                            ),
                            child: Center(
                              child: Text(
                                option.isNotEmpty ? option[0].toUpperCase() : '?',
                                style: const TextStyle(
                                    color: Colors.white,
                                    fontWeight: FontWeight.w700,
                                    fontSize: 13),
                              ),
                            ),
                          ),
                          const SizedBox(width: 12),
                          Text(option,
                              style: const TextStyle(
                                  color: AppTheme.textDark,
                                  fontWeight: FontWeight.w500,
                                  fontSize: 14)),
                        ],
                      ),
                    ),
                  );
                },
              ),
            ),
          ),
        );
      },
    );
  }
}
