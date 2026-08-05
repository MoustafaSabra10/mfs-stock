class Product {
  final int id;
  final String name;
  final String referenceCode;
  final String sizes;
  final int piecesPerSeries; // stored column in DB
  final double costPerPiece;
  final double sellPerPiece;
  final String? imagePath;
  final int stockSeries;

  Product({
    required this.id,
    required this.name,
    required this.referenceCode,
    required this.sizes,
    required this.piecesPerSeries,
    required this.costPerPiece,
    required this.sellPerPiece,
    this.imagePath,
    required this.stockSeries,
  });

  int get totalPieces        => stockSeries * piecesPerSeries;
  double get profitPerPiece  => sellPerPiece - costPerPiece;
  double get revenuePerSeries  => sellPerPiece * piecesPerSeries;
  double get costPerSeriesVal  => costPerPiece * piecesPerSeries;
  double get profitPerSeriesVal => revenuePerSeries - costPerSeriesVal;

  factory Product.fromRow(Map<String, String?> row) {
    return Product(
      id:              int.tryParse(row['id'] ?? '0') ?? 0,
      name:            row['name'] ?? '',
      referenceCode:   row['reference_code'] ?? '',
      sizes:           row['sizes'] ?? '',
      piecesPerSeries: int.tryParse(row['pieces_per_series'] ?? '0') ?? 0,
      costPerPiece:    double.tryParse(row['cost_per_piece'] ?? '0') ?? 0,
      sellPerPiece:    double.tryParse(row['sell_per_piece'] ?? '0') ?? 0,
      imagePath:       row['image_path'],
      stockSeries:     int.tryParse(row['stock_series'] ?? '0') ?? 0,
    );
  }
}
