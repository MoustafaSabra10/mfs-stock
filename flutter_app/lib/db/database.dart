import 'package:mysql_client/mysql_client.dart';
import '../config.dart';

class DB {
  static MySQLConnection? _conn;

  static Future<MySQLConnection> get connection async {
    if (_conn == null || !_conn!.connected) {
      _conn = await MySQLConnection.createConnection(
        host: AppConfig.dbHost,
        port: AppConfig.dbPort,
        databaseName: AppConfig.dbName,
        userName: AppConfig.dbUser,
        password: AppConfig.dbPassword,
        secure: false,
      );
      await _conn!.connect();
    }
    return _conn!;
  }

  /// Run a SELECT query. Returns list of row maps.
  static Future<List<Map<String, String?>>> query(
    String sql, [
    Map<String, dynamic>? params,
  ]) async {
    final conn = await connection;
    final result = await conn.execute(sql, params);
    return result.rows.map((r) => r.assoc()).toList();
  }

  /// Run an INSERT / UPDATE / DELETE. Returns affected rows.
  static Future<int> execute(
    String sql, [
    Map<String, dynamic>? params,
  ]) async {
    final conn = await connection;
    final result = await conn.execute(sql, params);
    return result.affectedRows.toInt();
  }

  /// Returns the last inserted auto-increment ID.
  static Future<int> insertGetId(
    String sql, [
    Map<String, dynamic>? params,
  ]) async {
    final conn = await connection;
    final result = await conn.execute(sql, params);
    return result.lastInsertID.toInt();
  }

  static Future<void> dispose() async {
    await _conn?.close();
    _conn = null;
  }
}
