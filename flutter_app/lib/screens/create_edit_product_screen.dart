import 'dart:io';
import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:file_picker/file_picker.dart';
import 'package:path/path.dart' as p;
import '../db/database.dart';
import '../models/product.dart';
import '../theme.dart';
import '../config.dart';

class CreateEditProductScreen extends StatefulWidget {
  final Product? product; // null = create, non-null = edit
  const CreateEditProductScreen({super.key, this.product});

  @override
  State<CreateEditProductScreen> createState() => _CreateEditProductScreenState();
}

class _CreateEditProductScreenState extends State<CreateEditProductScreen> {
  final _formKey        = GlobalKey<FormState>();
  final _nameCtrl       = TextEditingController();
  final _refCtrl        = TextEditingController();
  final _sizesCtrl      = TextEditingController();
  final _ppsCtrl        = TextEditingController(); // pieces per series
  final _costCtrl       = TextEditingController();
  final _sellCtrl       = TextEditingController();
  final _stockCtrl      = TextEditingController();

  bool    _saving            = false;
  String? _pickedImagePath;   // newly picked from file picker
  String? _existingImagePath; // from product being edited
  bool    _removeImage       = false; // user explicitly cleared the image

  bool get _isEdit => widget.product != null;

  /// Convert a stored image_path (relative or old absolute) to a local File path for display.
  static String? _toLocalPath(String? stored) {
    if (stored == null || stored.isEmpty) return null;
    // Old absolute path (contains drive letter like C:/)
    if (stored.contains(':')) return stored.replaceAll('/', r'\');
    // New relative path: product-images/filename.jpg
    return '${AppConfig.productImagesDir}\\${p.basename(stored)}';
  }

  // What to actually show in the preview
  String? get _previewPath {
    if (_pickedImagePath != null) return _toLocalPath(_pickedImagePath);
    if (_removeImage) return null;
    return _toLocalPath(_existingImagePath);
  }

  @override
  void initState() {
    super.initState();
    if (_isEdit) {
      final p = widget.product!;
      _nameCtrl.text       = p.name;
      _refCtrl.text        = p.referenceCode;
      _sizesCtrl.text      = p.sizes;
      _ppsCtrl.text        = p.piecesPerSeries.toString();
      _costCtrl.text       = p.costPerPiece.toString();
      _sellCtrl.text       = p.sellPerPiece.toString();
      _stockCtrl.text      = p.stockSeries.toString();
      _existingImagePath   = (p.imagePath?.isNotEmpty == true) ? p.imagePath : null;
    }
    // Auto-generate ref code when name changes (create mode only)
    if (!_isEdit) {
      _nameCtrl.addListener(_autoRef);
    }
  }

  void _autoRef() {
    final name = _nameCtrl.text.trim();
    if (name.isEmpty) return;
    final parts = name.split(' ').where((w) => w.isNotEmpty).toList();
    final code  = parts.map((w) => w[0].toUpperCase()).join() +
        (parts.isNotEmpty ? parts.last.substring(parts.last.length > 2 ? parts.last.length - 2 : 0).toUpperCase() : '');
    _refCtrl.text = code;
  }

  @override
  void dispose() {
    _nameCtrl.removeListener(_autoRef);
    _nameCtrl.dispose(); _refCtrl.dispose(); _sizesCtrl.dispose();
    _ppsCtrl.dispose(); _costCtrl.dispose(); _sellCtrl.dispose();
    _stockCtrl.dispose();
    super.dispose();
  }

  Future<void> _pickImage() async {
    final result = await FilePicker.platform.pickFiles(
      type: FileType.image,
      allowMultiple: false,
    );
    if (result == null || result.files.single.path == null) return;

    final sourcePath = result.files.single.path!;
    try {
      // Ensure the shared folder exists
      final destDir = Directory(AppConfig.productImagesDir);
      if (!await destDir.exists()) await destDir.create(recursive: true);

      // Unique filename to avoid collisions
      final ext      = p.extension(sourcePath); // e.g. .jpg
      final filename = '${DateTime.now().millisecondsSinceEpoch}$ext';
      final destPath = '${AppConfig.productImagesDir}\\$filename';

      await File(sourcePath).copy(destPath);

      setState(() {
        // Store relative path — web serves it at /product-images/filename
        _pickedImagePath = 'product-images/$filename';
        _removeImage = false;
      });
    } catch (e) {
      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(content: Text('Could not copy image: $e'), backgroundColor: AppTheme.danger),
        );
      }
    }
  }

  void _clearImage() {
    setState(() {
      _pickedImagePath = null;
      _removeImage     = true;
    });
  }

  Future<void> _save() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => _saving = true);

    try {
      final name   = _nameCtrl.text.trim();
      final ref    = _refCtrl.text.trim();
      final sizes  = _sizesCtrl.text.trim();
      final pps    = int.tryParse(_ppsCtrl.text.trim()) ?? 0;
      final cost   = double.tryParse(_costCtrl.text.trim()) ?? 0;
      final sell   = double.tryParse(_sellCtrl.text.trim()) ?? 0;
      final stock  = int.tryParse(_stockCtrl.text.trim()) ?? 0;

      // Check reference code uniqueness — inline all values, no named params
      if (ref.isNotEmpty) {
        final refSqlCheck = "'${ref.replaceAll("'", "''")}'";
        final excludeSelf = _isEdit ? 'AND id != ${widget.product!.id}' : '';
        final existing = await DB.query(
          "SELECT id FROM products WHERE reference_code = $refSqlCheck AND deleted_at IS NULL $excludeSelf",
        );
        if (existing.isNotEmpty) {
          if (mounted) {
            ScaffoldMessenger.of(context).showSnackBar(
              const SnackBar(content: Text('Reference code already taken'), backgroundColor: AppTheme.danger),
            );
          }
          setState(() => _saving = false);
          return;
        }
      }

      // Build SQL fragments — all inlined, no named params
      final nameSql  = "'${name.replaceAll("'", "''")}'";
      final sizesSql = "'${sizes.replaceAll("'", "''")}'";
      final refSql   = ref.isEmpty ? 'NULL' : "'${ref.replaceAll("'", "''")}'";

      // Image path: new pick (relative e.g. product-images/xyz.jpg), keep existing, or NULL
      String? finalImagePath;
      if (_pickedImagePath != null) {
        finalImagePath = _pickedImagePath; // already relative with forward slashes
      } else if (!_removeImage && _existingImagePath != null) {
        finalImagePath = _existingImagePath;
      }
      // Always store with forward slashes (new relative paths already have them;
      // old absolute paths need backslashes replaced so MySQL doesn't corrupt them).
      final safeImagePath = finalImagePath?.replaceAll('\\', '/');
      final imgSql = safeImagePath == null
          ? 'NULL'
          : "'${safeImagePath.replaceAll("'", "''")}'";

      if (_isEdit) {
        await DB.execute(
          "UPDATE products SET name=$nameSql, reference_code=$refSql, sizes=$sizesSql, "
          "pieces_per_series=$pps, cost_per_piece=$cost, sell_per_piece=$sell, "
          "image_path=$imgSql, stock_series=$stock, updated_at=NOW() "
          "WHERE id=${widget.product!.id}",
        );
      } else {
        await DB.execute(
          "INSERT INTO products (name, reference_code, sizes, pieces_per_series, cost_per_piece, "
          "sell_per_piece, image_path, stock_series, created_at, updated_at) "
          "VALUES ($nameSql, $refSql, $sizesSql, $pps, $cost, $sell, $imgSql, $stock, NOW(), NOW())",
        );
      }

      if (mounted) {
        ScaffoldMessenger.of(context).showSnackBar(
          SnackBar(
            content: Text(_isEdit ? '✅ Product updated!' : '✅ Product created!'),
            backgroundColor: AppTheme.success,
          ),
        );
        Navigator.pop(context, true);
      }
    } catch (e) {
      if (mounted) {
        showDialog(
          context: context,
          builder: (_) => AlertDialog(
            title: const Text('Save Failed'),
            content: Text(e.toString()),
            actions: [TextButton(onPressed: () => Navigator.pop(context), child: const Text('OK'))],
          ),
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
        title: Text(_isEdit ? 'Edit Product' : 'New Product'),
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
      body: Form(
        key: _formKey,
        child: ListView(
          padding: const EdgeInsets.all(16),
          children: [
            // ── Image picker ─────────────────────────────────────────
            _section('Product Photo'),
            const SizedBox(height: 10),
            _imagePicker(),
            const SizedBox(height: 24),

            // ── Basic Info ────────────────────────────────────────────
            _section('Basic Info'),
            const SizedBox(height: 10),
            TextFormField(
              controller: _nameCtrl,
              decoration: const InputDecoration(labelText: 'Product Name *', prefixIcon: Icon(Icons.label_outline)),
              textCapitalization: TextCapitalization.words,
              validator: (v) => (v == null || v.trim().isEmpty) ? 'Name is required' : null,
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _refCtrl,
              decoration: InputDecoration(
                labelText: 'Reference Code',
                prefixIcon: const Icon(Icons.qr_code_rounded),
                suffixIcon: IconButton(
                  icon: const Icon(Icons.auto_awesome_rounded, color: AppTheme.primary, size: 20),
                  tooltip: 'Auto-generate',
                  onPressed: _autoRef,
                ),
              ),
              textCapitalization: TextCapitalization.characters,
            ),
            const SizedBox(height: 12),
            TextFormField(
              controller: _sizesCtrl,
              decoration: const InputDecoration(
                labelText: 'Sizes',
                prefixIcon: Icon(Icons.straighten_rounded),
                hintText: 'e.g. 0-3M, 3-6M, 6-9M',
              ),
            ),
            const SizedBox(height: 24),

            // ── Pricing ───────────────────────────────────────────────
            _section('Pricing'),
            const SizedBox(height: 10),
            Row(children: [
              Expanded(child: TextFormField(
                controller: _costCtrl,
                decoration: const InputDecoration(labelText: 'Cost / piece *', prefixText: '\$ '),
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                inputFormatters: [FilteringTextInputFormatter.allow(RegExp(r'^\d+\.?\d{0,2}'))],
                validator: (v) => (v == null || v.isEmpty) ? 'Required' : null,
              )),
              const SizedBox(width: 12),
              Expanded(child: TextFormField(
                controller: _sellCtrl,
                decoration: const InputDecoration(labelText: 'Sell / piece *', prefixText: '\$ '),
                keyboardType: const TextInputType.numberWithOptions(decimal: true),
                inputFormatters: [FilteringTextInputFormatter.allow(RegExp(r'^\d+\.?\d{0,2}'))],
                validator: (v) => (v == null || v.isEmpty) ? 'Required' : null,
              )),
            ]),
            const SizedBox(height: 24),

            // ── Stock ─────────────────────────────────────────────────
            _section('Stock'),
            const SizedBox(height: 10),
            Row(children: [
              Expanded(child: TextFormField(
                controller: _ppsCtrl,
                decoration: const InputDecoration(
                  labelText: 'Pieces / series *',
                  prefixIcon: Icon(Icons.inventory_2_outlined),
                ),
                keyboardType: TextInputType.number,
                inputFormatters: [FilteringTextInputFormatter.digitsOnly],
                validator: (v) => (v == null || v.isEmpty) ? 'Required' : null,
              )),
              const SizedBox(width: 12),
              Expanded(child: TextFormField(
                controller: _stockCtrl,
                decoration: InputDecoration(
                  labelText: _isEdit ? 'Stock (series)' : 'Initial Stock',
                  prefixIcon: const Icon(Icons.layers_outlined),
                ),
                keyboardType: TextInputType.number,
                inputFormatters: [FilteringTextInputFormatter.digitsOnly],
              )),
            ]),

            // ── Live profit preview ───────────────────────────────────
            const SizedBox(height: 24),
            _profitPreview(),
            const SizedBox(height: 80),
          ],
        ),
      ),
    );
  }

  Widget _imagePicker() {
    final preview = _previewPath;
    return GestureDetector(
      onTap: _pickImage,
      child: Container(
        height: 180,
        decoration: BoxDecoration(
          color: Colors.white,
          borderRadius: BorderRadius.circular(16),
          border: Border.all(
            color: preview != null ? AppTheme.primary.withOpacity(0.4) : AppTheme.border,
            width: preview != null ? 2 : 1.5,
          ),
        ),
        clipBehavior: Clip.antiAlias,
        child: preview != null
            ? Stack(
                fit: StackFit.expand,
                children: [
                  Image.file(
                    File(preview),
                    fit: BoxFit.cover,
                    errorBuilder: (_, __, ___) => _photoPlaceholder(hasError: true),
                  ),
                  // Remove button (top-right)
                  Positioned(
                    top: 8,
                    right: 8,
                    child: GestureDetector(
                      onTap: _clearImage,
                      child: Container(
                        width: 32,
                        height: 32,
                        decoration: BoxDecoration(
                          color: Colors.black54,
                          borderRadius: BorderRadius.circular(16),
                        ),
                        child: const Icon(Icons.close_rounded, color: Colors.white, size: 18),
                      ),
                    ),
                  ),
                  // Change overlay (bottom strip)
                  Positioned(
                    left: 0, right: 0, bottom: 0,
                    child: Container(
                      padding: const EdgeInsets.symmetric(vertical: 8),
                      color: Colors.black38,
                      child: const Row(
                        mainAxisAlignment: MainAxisAlignment.center,
                        children: [
                          Icon(Icons.photo_camera_rounded, color: Colors.white, size: 16),
                          SizedBox(width: 6),
                          Text('Tap to change photo',
                              style: TextStyle(color: Colors.white, fontSize: 12, fontWeight: FontWeight.w500)),
                        ],
                      ),
                    ),
                  ),
                ],
              )
            : _photoPlaceholder(),
      ),
    );
  }

  Widget _photoPlaceholder({bool hasError = false}) {
    return Column(
      mainAxisAlignment: MainAxisAlignment.center,
      children: [
        Icon(
          hasError ? Icons.broken_image_outlined : Icons.add_photo_alternate_outlined,
          size: 48,
          color: hasError ? AppTheme.danger.withOpacity(0.4) : AppTheme.textLight,
        ),
        const SizedBox(height: 10),
        Text(
          hasError ? 'Image not found' : 'Tap to add a photo',
          style: TextStyle(
            color: hasError ? AppTheme.danger.withOpacity(0.6) : AppTheme.textMid,
            fontSize: 13,
            fontWeight: FontWeight.w500,
          ),
        ),
        if (!hasError) ...[
          const SizedBox(height: 4),
          const Text(
            'JPG, PNG or WebP',
            style: TextStyle(color: AppTheme.textLight, fontSize: 11),
          ),
        ],
      ],
    );
  }

  Widget _section(String label) => Text(label,
      style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600,
          color: AppTheme.textMid, letterSpacing: 0.5));

  Widget _profitPreview() {
    return AnimatedBuilder(
      animation: Listenable.merge([_costCtrl, _sellCtrl, _ppsCtrl]),
      builder: (_, __) {
        final c = double.tryParse(_costCtrl.text) ?? 0;
        final s = double.tryParse(_sellCtrl.text) ?? 0;
        final p = int.tryParse(_ppsCtrl.text) ?? 0;
        final pr = s - c;
        final ps = pr * p;
        if (c == 0 && s == 0) return const SizedBox.shrink();
        return Container(
          padding: const EdgeInsets.all(14),
          decoration: BoxDecoration(
            color: pr >= 0 ? AppTheme.green50 : AppTheme.red50,
            borderRadius: BorderRadius.circular(12),
            border: Border.all(color: pr >= 0 ? AppTheme.success.withOpacity(0.3) : AppTheme.danger.withOpacity(0.3)),
          ),
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              _previewStat('Profit/pc', '\$${pr.toStringAsFixed(2)}', pr >= 0 ? AppTheme.success : AppTheme.danger),
              _previewStat('Profit/series', '\$${ps.toStringAsFixed(2)}', pr >= 0 ? AppTheme.success : AppTheme.danger),
            ],
          ),
        );
      },
    );
  }

  Widget _previewStat(String label, String value, Color color) => Column(
    children: [
      Text(value, style: TextStyle(fontWeight: FontWeight.w700, color: color, fontSize: 15)),
      Text(label, style: const TextStyle(fontSize: 11, color: AppTheme.textMid)),
    ],
  );
}
