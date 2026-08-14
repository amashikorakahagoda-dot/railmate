import 'package:flutter/material.dart';
import 'package:provider/provider.dart';

import 'package:railmate_app/core/services/location_service.dart';
import 'package:railmate_app/features/auth/providers/auth_provider.dart';
import 'package:railmate_app/features/home/providers/home_provider.dart';
import 'package:railmate_app/features/journey/providers/journey_provider.dart';
import 'package:railmate_app/features/profile/providers/profile_provider.dart';
import 'package:railmate_app/features/settings/providers/settings_provider.dart';
import 'package:railmate_app/shared/themes/app_theme.dart';
import 'package:railmate_app/app/routes/app_routes.dart';
import 'package:railmate_app/features/auth/screens/login_screen.dart';

void main() async {
  WidgetsFlutterBinding.ensureInitialized();
  runApp(const RailMateApp());
}

class RailMateApp extends StatelessWidget {
  const RailMateApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider()),
        ChangeNotifierProvider(create: (_) => HomeProvider()),
        ChangeNotifierProvider(create: (_) => JourneyProvider()),
        ChangeNotifierProvider(create: (_) => ProfileProvider()),
        ChangeNotifierProvider(create: (_) => SettingsProvider()),
      ],
      child: MaterialApp(
        title: 'RailMate',
        debugShowCheckedModeBanner: false,
        theme: AppTheme.lightTheme,
        darkTheme: AppTheme.darkTheme,
        themeMode: ThemeMode.system,
        initialRoute: LoginScreen.routeName,
        routes: AppRoutes.routes,
        onGenerateRoute: AppRoutes.onGenerateRoute,
      ),
    );
  }
}