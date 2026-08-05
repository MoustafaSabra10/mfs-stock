import 'package:flutter/material.dart';

class AppTheme {
  // ── Brand palette ───────────────────────────────────────────────────────────
  static const Color primary    = Color(0xFF4F46E5); // indigo-600
  static const Color secondary  = Color(0xFF7C3AED); // purple-600
  static const Color success    = Color(0xFF10B981); // emerald-500
  static const Color warning    = Color(0xFFF59E0B); // amber-500
  static const Color danger     = Color(0xFFEF4444); // red-500
  static const Color background = Color(0xFFF8FAFC); // slate-50
  static const Color cardBg     = Colors.white;

  // ── Text ────────────────────────────────────────────────────────────────────
  static const Color textDark   = Color(0xFF1E293B); // slate-800
  static const Color textMid    = Color(0xFF64748B); // slate-500
  static const Color textLight  = Color(0xFF94A3B8); // slate-400

  // ── Borders & surfaces ──────────────────────────────────────────────────────
  static const Color border     = Color(0xFFE2E8F0); // slate-200
  static const Color indigo50   = Color(0xFFEEF2FF);
  static const Color green50    = Color(0xFFECFDF5);
  static const Color amber50    = Color(0xFFFFFBEB);
  static const Color red50      = Color(0xFFFEF2F2);

  // ── Gradient ─────────────────────────────────────────────────────────────────
  static const LinearGradient primaryGradient = LinearGradient(
    colors: [primary, secondary],
    begin: Alignment.topLeft,
    end: Alignment.bottomRight,
  );

  // ── Shared card decoration ───────────────────────────────────────────────────
  static BoxDecoration get cardDecoration => BoxDecoration(
    color: Colors.white,
    borderRadius: BorderRadius.circular(14),
    boxShadow: const [
      BoxShadow(
        color: Color(0x0A000000),
        blurRadius: 10,
        offset: Offset(0, 2),
      ),
    ],
  );

  // ── Theme ────────────────────────────────────────────────────────────────────
  static ThemeData get theme => ThemeData(
    useMaterial3: true,
    colorScheme: ColorScheme.fromSeed(
      seedColor: primary,
      brightness: Brightness.light,
    ),
    scaffoldBackgroundColor: background,
    appBarTheme: const AppBarTheme(
      backgroundColor: Colors.white,
      foregroundColor: textDark,
      elevation: 0,
      scrolledUnderElevation: 0.5,
      surfaceTintColor: Colors.transparent,
      titleTextStyle: TextStyle(
        color: textDark,
        fontSize: 17,
        fontWeight: FontWeight.w700,
        letterSpacing: -0.2,
      ),
    ),
    cardTheme: CardThemeData(
      color: cardBg,
      elevation: 0,
      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
      margin: EdgeInsets.zero,
    ),
    inputDecorationTheme: InputDecorationTheme(
      filled: true,
      fillColor: background,
      border: OutlineInputBorder(
        borderRadius: BorderRadius.circular(10),
        borderSide: const BorderSide(color: border),
      ),
      enabledBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(10),
        borderSide: const BorderSide(color: border),
      ),
      focusedBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(10),
        borderSide: const BorderSide(color: primary, width: 2),
      ),
      errorBorder: OutlineInputBorder(
        borderRadius: BorderRadius.circular(10),
        borderSide: const BorderSide(color: danger),
      ),
      contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 13),
      labelStyle: const TextStyle(color: textMid, fontSize: 14),
      hintStyle: const TextStyle(color: textLight, fontSize: 14),
    ),
    elevatedButtonTheme: ElevatedButtonThemeData(
      style: ElevatedButton.styleFrom(
        backgroundColor: primary,
        foregroundColor: Colors.white,
        elevation: 0,
        padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 13),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(10)),
        textStyle: const TextStyle(fontWeight: FontWeight.w600, fontSize: 14),
      ),
    ),
    textButtonTheme: TextButtonThemeData(
      style: TextButton.styleFrom(
        foregroundColor: primary,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(8)),
      ),
    ),
    dividerTheme: const DividerThemeData(color: border, thickness: 1, space: 1),
    snackBarTheme: const SnackBarThemeData(
      behavior: SnackBarBehavior.floating,
      shape: RoundedRectangleBorder(
        borderRadius: BorderRadius.all(Radius.circular(10)),
      ),
    ),
  );
}
