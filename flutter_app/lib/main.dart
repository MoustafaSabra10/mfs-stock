import 'package:flutter/material.dart';
import 'theme.dart';
import 'screens/dashboard_screen.dart';
import 'screens/orders_screen.dart';
import 'screens/products_screen.dart';
import 'screens/clients_screen.dart';
import 'screens/restock_screen.dart';
import 'screens/chat_screen.dart';

void main() => runApp(const MFSApp());

class MFSApp extends StatelessWidget {
  const MFSApp({super.key});
  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'MFS Stock',
      debugShowCheckedModeBanner: false,
      theme: AppTheme.theme,
      home: const MainShell(),
    );
  }
}

class MainShell extends StatefulWidget {
  const MainShell({super.key});
  @override
  State<MainShell> createState() => _MainShellState();
}

class _MainShellState extends State<MainShell> {
  int _index = 0;
  int _clientsEpoch = 0;

  @override
  Widget build(BuildContext context) {
    final screens = [
      const DashboardScreen(),
      const OrdersScreen(),
      const ProductsScreen(),
      ClientsScreen(key: ValueKey(_clientsEpoch)),
      const RestockScreen(),
      const ChatScreen(),
    ];

    return Scaffold(
      backgroundColor: AppTheme.background,
      body: IndexedStack(index: _index, children: screens),
      bottomNavigationBar: Container(
        decoration: const BoxDecoration(
          color: Colors.white,
          boxShadow: [BoxShadow(color: Color(0x12000000), blurRadius: 16, offset: Offset(0, -2))],
        ),
        child: NavigationBar(
          selectedIndex: _index,
          onDestinationSelected: (i) {
            setState(() {
              if (i == 3) _clientsEpoch++;
              _index = i;
            });
          },
          backgroundColor: Colors.transparent,
          indicatorColor: const Color(0x1A4F46E5),
          surfaceTintColor: Colors.transparent,
          elevation: 0,
          destinations: const [
            NavigationDestination(
              icon: Icon(Icons.dashboard_outlined, size: 22),
              selectedIcon: Icon(Icons.dashboard_rounded, size: 22),
              label: 'Dashboard',
            ),
            NavigationDestination(
              icon: Icon(Icons.receipt_long_outlined, size: 22),
              selectedIcon: Icon(Icons.receipt_long_rounded, size: 22),
              label: 'Orders',
            ),
            NavigationDestination(
              icon: Icon(Icons.inventory_2_outlined, size: 22),
              selectedIcon: Icon(Icons.inventory_2_rounded, size: 22),
              label: 'Products',
            ),
            NavigationDestination(
              icon: Icon(Icons.people_outline_rounded, size: 22),
              selectedIcon: Icon(Icons.people_rounded, size: 22),
              label: 'Clients',
            ),
            NavigationDestination(
              icon: Icon(Icons.local_shipping_outlined, size: 22),
              selectedIcon: Icon(Icons.local_shipping_rounded, size: 22),
              label: 'Restock',
            ),
            NavigationDestination(
              icon: Icon(Icons.auto_awesome_outlined, size: 22),
              selectedIcon: Icon(Icons.auto_awesome_rounded, size: 22),
              label: 'AI Chat',
            ),
          ],
        ),
      ),
    );
  }
}
