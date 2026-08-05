class RestockLog {
  final int id;
  final int productId;
  final String? productName;
  final int seriesAdded;
  final bool arrived;
  final DateTime restockedAt;

  RestockLog({
    required this.id,
    required this.productId,
    this.productName,
    required this.seriesAdded,
    required this.arrived,
    required this.restockedAt,
  });

  factory RestockLog.fromRow(Map<String, String?> row) {
    return RestockLog(
      id:           int.tryParse(row['id'] ?? '0') ?? 0,
      productId:    int.tryParse(row['product_id'] ?? '0') ?? 0,
      productName:  row['product_name'],
      seriesAdded:  int.tryParse(row['series_added'] ?? '0') ?? 0,
      arrived:      (row['arrived'] ?? '0') == '1',
      restockedAt:  DateTime.tryParse(row['restocked_at'] ?? '') ?? DateTime.now(),
    );
  }
}
