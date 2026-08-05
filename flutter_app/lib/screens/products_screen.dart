import 'dart:io';
import 'package:flutter/material.dart';
import '../db/database.dart';
import '../models/product.dart';
import '../theme.dart';
import '../config.dart';
import 'create_edit_product_screen.dart';

class ProductsScreen extends StatefulWidget {
  const ProductsScreen({super.key});
  @override
  State<ProductsScreen> createState() => _ProductsScreenState();
}

class _ProductsScreenState extends State<ProductsScreen> {
  List<Product> _products = [];
  bool _loading = false;
  String _error = '';
  String _search = '';

  @override
  void initState() { super.initState(); _load(); }

  Future<void> _load() async {
    setState(() { _loading = true; _error = ''; });
    try {
      final rows = await DB.query("SELECT * FROM products WHERE deleted_at IS NULL ORDER BY name ASC");
      if (mounted) setState(() { _products = rows.map(Product.fromRow).toList(); _loading = false; });
    } catch (e) {
      if (mounted) setState(() { _error = e.toString(); _loading = false; });
    }
  }

  Future<void> _delete(Product p) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        title: const Text('Delete Product?'),
        content: Text('${p.name} will be removed. Order history is preserved.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancel')),
          TextButton(onPressed: () => Navigator.pop(ctx, true), child: const Text('Delete', style: TextStyle(color: AppTheme.danger))),
        ],
      ),
    );
    if (ok != true || !mounted) return;
    try {
      await DB.execute("UPDATE products SET deleted_at = NOW() WHERE id = ${p.id}");
      setState(() => _products.removeWhere((x) => x.id == p.id));
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text('${p.name} deleted'), backgroundColor: AppTheme.success));
    } catch (e) {
      if (mounted) showDialog(context: context, builder: (_) => AlertDialog(title: const Text('Delete Failed'), content: Text(e.toString()), actions: [TextButton(onPressed: () => Navigator.pop(context), child: const Text('OK'))]));
    }
  }

  Future<void> _openCreate() async {
    await Navigator.push(context, MaterialPageRoute(builder: (_) => const CreateEditProductScreen()));
    _load();
  }

  Future<void> _openEdit(Product p) async {
    await Navigator.push(context, MaterialPageRoute(builder: (_) => CreateEditProductScreen(product: p)));
    _load();
  }

  Color _stockColor(int s) => s == 0 ? AppTheme.danger : s <= AppConfig.lowStockThresh ? AppTheme.warning : AppTheme.success;

  List<Product> get _filtered => _search.isEmpty ? _products
      : _products.where((p) => p.name.toLowerCase().contains(_search) || p.referenceCode.toLowerCase().contains(_search)).toList();

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppTheme.background,
      body: Column(children: [
        Container(
          color: Colors.white,
          padding: const EdgeInsets.fromLTRB(24, 20, 20, 14),
          child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            Row(children: [
              const Expanded(child: Text('Products', style: TextStyle(fontSize: 22, fontWeight: FontWeight.w800, color: AppTheme.textDark))),
              FilledButton.icon(
                onPressed: _openCreate,
                icon: const Icon(Icons.add_rounded, size: 18),
                label: const Text('New Product', style: TextStyle(fontWeight: FontWeight.w600)),
                style: FilledButton.styleFrom(backgroundColor: AppTheme.primary, padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 12), shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10))),
              ),
            ]),
            const SizedBox(height: 14),
            TextField(
              decoration: InputDecoration(
                hintText: 'Search products...',
                prefixIcon: const Icon(Icons.search_rounded, color: AppTheme.textLight, size: 20),
                contentPadding: const EdgeInsets.symmetric(vertical: 10),
                filled: true, fillColor: AppTheme.background,
                border: OutlineInputBorder(borderRadius: BorderRadius.circular(10), borderSide: const BorderSide(color: AppTheme.border)),
                enabledBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(10), borderSide: const BorderSide(color: AppTheme.border)),
                focusedBorder: OutlineInputBorder(borderRadius: BorderRadius.circular(10), borderSide: const BorderSide(color: AppTheme.primary, width: 1.5)),
              ),
              onChanged: (v) => setState(() => _search = v.toLowerCase()),
            ),
          ]),
        ),
        Expanded(child: _loading
          ? const Center(child: CircularProgressIndicator(color: AppTheme.primary))
          : _error.isNotEmpty
            ? Center(child: Column(mainAxisSize: MainAxisSize.min, children: [
                const Icon(Icons.error_outline, color: AppTheme.danger, size: 40),
                const SizedBox(height: 8),
                Text(_error, style: const TextStyle(color: AppTheme.danger), textAlign: TextAlign.center),
                const SizedBox(height: 12),
                ElevatedButton(onPressed: _load, child: const Text('Retry')),
              ]))
            : _filtered.isEmpty
              ? Center(child: Column(mainAxisSize: MainAxisSize.min, children: [
                  const Icon(Icons.inventory_2_outlined, size: 48, color: AppTheme.textLight),
                  const SizedBox(height: 12),
                  Text(_search.isEmpty ? 'No products yet' : 'No results for "$_search"', style: const TextStyle(color: AppTheme.textMid, fontSize: 15)),
                  if (_search.isEmpty) ...[const SizedBox(height: 16), ElevatedButton.icon(icon: const Icon(Icons.add_rounded), label: const Text('Add First Product'), onPressed: _openCreate)],
                ]))
              : RefreshIndicator(
                  color: AppTheme.primary,
                  onRefresh: _load,
                  child: ListView.separated(
                    padding: const EdgeInsets.fromLTRB(20, 16, 20, 32),
                    itemCount: _filtered.length,
                    separatorBuilder: (_, __) => const SizedBox(height: 10),
                    itemBuilder: (_, i) {
                      final p = _filtered[i];
                      return _ProductCard(product: p, stockColor: _stockColor(p.stockSeries), onEdit: () => _openEdit(p), onDelete: () => _delete(p));
                    },
                  ),
                ),
        ),
      ]),
    );
  }
}


// _ProductCard
class _ProductCard extends StatelessWidget {
  final Product product;
  final Color stockColor;
  final VoidCallback onEdit;
  final VoidCallback onDelete;
  const _ProductCard({required this.product, required this.stockColor, required this.onEdit, required this.onDelete});

  @override
  Widget build(BuildContext context) {
    return Container(
      decoration: AppTheme.cardDecoration,
      clipBehavior: Clip.antiAlias,
      child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
        _imageBanner(context),
        Padding(
          padding: const EdgeInsets.all(14),
          child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
            Row(children: [
              Expanded(child: Column(crossAxisAlignment: CrossAxisAlignment.start, children: [
                Text(product.name, style: const TextStyle(fontWeight: FontWeight.w700, fontSize: 14, color: AppTheme.textDark)),
                if (product.referenceCode.isNotEmpty) Text(product.referenceCode, style: const TextStyle(fontSize: 11, color: AppTheme.textLight)),
              ])),
              Container(
                padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                decoration: BoxDecoration(color: stockColor.withOpacity(0.1), borderRadius: BorderRadius.circular(20)),
                child: Row(mainAxisSize: MainAxisSize.min, children: [
                  Icon(Icons.inventory_2_rounded, size: 11, color: stockColor),
                  const SizedBox(width: 4),
                  Text('${product.stockSeries} series', style: TextStyle(fontSize: 11, fontWeight: FontWeight.w600, color: stockColor)),
                ]),
              ),
            ]),
            const SizedBox(height: 10),
            Row(children: [
              _chip(Icons.straighten_rounded, product.sizes.isNotEmpty ? product.sizes : '---'),
              const SizedBox(width: 6),
              _chip(Icons.category_rounded, '${product.piecesPerSeries} pcs/series'),
            ]),
            const SizedBox(height: 12),
            const Divider(color: AppTheme.border, height: 1),
            const SizedBox(height: 12),
            Row(children: [
              Expanded(child: _priceBox('Cost/pc', '\$${product.costPerPiece.toStringAsFixed(2)}', AppTheme.textMid)),
              const SizedBox(width: 8),
              Expanded(child: _priceBox('Sell/pc', '\$${product.sellPerPiece.toStringAsFixed(2)}', AppTheme.primary)),
              const SizedBox(width: 8),
              Expanded(child: _priceBox('Profit/pc', '\$${product.profitPerPiece.toStringAsFixed(2)}', AppTheme.success)),
            ]),
            const SizedBox(height: 4),
            const Divider(color: AppTheme.border, height: 1),
            Row(mainAxisAlignment: MainAxisAlignment.end, children: [
              TextButton.icon(icon: const Icon(Icons.edit_outlined, size: 15), label: const Text('Edit'), style: TextButton.styleFrom(foregroundColor: AppTheme.primary, padding: const EdgeInsets.symmetric(horizontal: 10)), onPressed: onEdit),
              TextButton.icon(icon: const Icon(Icons.delete_outline_rounded, size: 15), label: const Text('Delete'), style: TextButton.styleFrom(foregroundColor: AppTheme.danger, padding: const EdgeInsets.symmetric(horizontal: 10)), onPressed: onDelete),
            ]),
          ]),
        ),
      ]),
    );
  }

  /// Convert stored image_path to an absolute local file path.
  /// New paths: "product-images/filename.jpg" → AppConfig.productImagesDir\filename.jpg
  /// Old paths: "C:/Users/..." absolute → normalise backslashes
  static String _localPath(String stored) {
    if (stored.contains(':')) {
      // Old absolute Windows path stored with forward slashes
      return stored.replaceAll('/', r'\');
    }
    // New relative path
    final filename = stored.replaceAll('product-images/', '');
    return '${AppConfig.productImagesDir}\\$filename';
  }

  Widget _imageBanner(BuildContext context) {
    final hasImage = product.imagePath != null && product.imagePath!.isNotEmpty;
    if (!hasImage) return _noImageBox();

    final path = _localPath(product.imagePath!);
    return GestureDetector(
      onTap: () => _showFullImage(context, path),
      child: Stack(
        children: [
          SizedBox(
            height: 150,
            width: double.infinity,
            child: Image.file(File(path), fit: BoxFit.cover,
                errorBuilder: (_, __, ___) => _noImageBox()),
          ),
          Positioned(
            bottom: 8, right: 8,
            child: Container(
              padding: const EdgeInsets.all(5),
              decoration: BoxDecoration(
                  color: Colors.black45,
                  borderRadius: BorderRadius.circular(8)),
              child: const Icon(Icons.zoom_in_rounded, color: Colors.white, size: 16),
            ),
          ),
        ],
      ),
    );
  }

  void _showFullImage(BuildContext context, String path) {
    showDialog(
      context: context,
      barrierColor: Colors.black87,
      builder: (ctx) => Dialog(
        backgroundColor: Colors.transparent,
        insetPadding: const EdgeInsets.all(12),
        child: Stack(
          alignment: Alignment.center,
          children: [
            InteractiveViewer(
              minScale: 0.5,
              maxScale: 4.0,
              child: Image.file(File(path), fit: BoxFit.contain),
            ),
            Positioned(
              top: 0, right: 0,
              child: IconButton(
                icon: const Icon(Icons.close_rounded, color: Colors.white, size: 28),
                onPressed: () => Navigator.pop(ctx),
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _noImageBox() => Container(
    height: 100, width: double.infinity, color: AppTheme.background,
    child: const Column(mainAxisAlignment: MainAxisAlignment.center, children: [
      Icon(Icons.image_outlined, size: 30, color: AppTheme.border),
      SizedBox(height: 4),
      Text('No photo', style: TextStyle(fontSize: 10, color: AppTheme.textLight)),
    ]),
  );

  Widget _chip(IconData icon, String label) => Container(
    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 4),
    decoration: BoxDecoration(color: AppTheme.background, borderRadius: BorderRadius.circular(6), border: Border.all(color: AppTheme.border)),
    child: Row(mainAxisSize: MainAxisSize.min, children: [
      Icon(icon, size: 11, color: AppTheme.textMid),
      const SizedBox(width: 4),
      Text(label, style: const TextStyle(fontSize: 11, color: AppTheme.textMid)),
    ]),
  );

  Widget _priceBox(String label, String value, Color color) => Container(
    padding: const EdgeInsets.symmetric(vertical: 8, horizontal: 8),
    decoration: BoxDecoration(color: color.withOpacity(0.06), borderRadius: BorderRadius.circular(8)),
    child: Column(children: [
      Text(value, style: TextStyle(fontWeight: FontWeight.w700, color: color, fontSize: 12)),
      const SizedBox(height: 2),
      Text(label, style: const TextStyle(fontSize: 10, color: AppTheme.textMid)),
    ]),
  );
}
