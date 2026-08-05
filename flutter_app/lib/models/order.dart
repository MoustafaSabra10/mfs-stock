import 'order_item.dart';

class Order {
  final int id;
  final String clientName;
  final double totalRevenue;
  final double totalCost;
  final double profit;
  final DateTime soldAt;
  List<OrderItem> items;

  Order({
    required this.id,
    required this.clientName,
    required this.totalRevenue,
    required this.totalCost,
    required this.profit,
    required this.soldAt,
    this.items = const [],
  });

  factory Order.fromRow(Map<String, String?> row) {
    return Order(
      id:           int.tryParse(row['id'] ?? '0') ?? 0,
      clientName:   row['client_name'] ?? '',
      totalRevenue: double.tryParse(row['total_revenue'] ?? '0') ?? 0,
      totalCost:    double.tryParse(row['total_cost'] ?? '0') ?? 0,
      profit:       double.tryParse(row['profit'] ?? '0') ?? 0,
      soldAt:       DateTime.tryParse(row['sold_at'] ?? '') ?? DateTime.now(),
    );
  }
}
