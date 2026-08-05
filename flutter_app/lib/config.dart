/// ─────────────────────────────────────────────────────────────────────────────
/// MFS Stock — Configuration
/// ─────────────────────────────────────────────────────────────────────────────
/// HOW TO FIND YOUR PC'S LOCAL IP:
///   Windows → open Command Prompt → type `ipconfig`
///             look for "IPv4 Address" under your Wi-Fi adapter
///             e.g. 192.168.1.5
///
/// MySQL must be reachable from the phone:
///   1. In my.ini set:  bind-address = 0.0.0.0
///   2. In MySQL run:
///        GRANT ALL ON baby_stock.* TO 'root'@'%' IDENTIFIED BY 'your_pass';
///        FLUSH PRIVILEGES;
///   3. Allow port 3306 in Windows Firewall (inbound rule)
///   4. Phone and PC must be on the same Wi-Fi network
/// ─────────────────────────────────────────────────────────────────────────────

class AppConfig {
  static const String dbHost     = '127.0.0.1';  // localhost, not your IP
  static const int    dbPort     = 3306;
  static const String dbName     = 'baby_stock';
  static const String dbUser     = 'root';
  static const String dbPassword = 'moustafasabra20';

  static const String shopName        = 'MFS';
  static const int    lowStockThresh  = 5;

  /// Shared product-images folder — Laravel serves this at /product-images/
  /// Update this path if you ever move the project folder.
  static const String productImagesDir =
      r'C:\Users\USER\Desktop\Capstone Projects\baby_stock\public\product-images';

  /// Laravel web app base URL — must be running (`php artisan serve`)
  static const String laravelUrl = 'http://127.0.0.1:8000';
}
