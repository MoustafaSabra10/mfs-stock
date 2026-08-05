class OrderItem {
  final int id;
  final int orderId;
  final int productId;
  final String? productName;
  final int seriesSold;
  final int piecesSold;
  final double sellPerPiece;
  final double totalRevenue;
  final double totalCost;
  final double profit;

  OrderItem({
    required this.id,
    required this.orderId,
    required this.productId,
    this.productName,
    required this.seriesSold,
    required this.piecesSold,
    required this.sellPerPiece,
    required this.totalRevenue,
    required this.totalCost,
    required this.profit,
  });

  factory OrderItem.fromRow(Map<String, String?> row) {
    return OrderItem(
      id:           int.tryParse(row['id'] ?? '0') ?? 0,
      orderId:      int.tryParse(row['order_id'] ?? '0') ?? 0,
      productId:    int.tryParse(row['product_id'] ?? '0') ?? 0,
      productName:  row['product_name'],
      seriesSold:   int.tryParse(row['series_sold'] ?? '0') ?? 0,
      piecesSold:   int.tryParse(row['pieces_sold'] ?? '0') ?? 0,
      sellPerPiece: double.tryParse(row['sell_per_piece'] ?? '0') ?? 0,
      totalRevenue: double.tryParse(row['total_revenue'] ?? '0') ?? 0,
      totalCost:    double.tryParse(row['total_cost'] ?? '0') ?? 0,
      profit:       double.tryParse(row['profit'] ?? '0') ?? 0,
    );
  }
}
