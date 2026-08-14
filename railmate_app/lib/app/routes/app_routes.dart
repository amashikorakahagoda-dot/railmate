import 'package:flutter/material.dart';
import 'package:railmate_app/features/auth/screens/login_screen.dart';
import 'package:railmate_app/features/journey/screens/journey_screen.dart';

class AppRoutes {
  static const String login = '/login';
  static const String startJourney = '/start-journey';

  static Map<String, WidgetBuilder> routes = {
    LoginScreen.routeName: (context) => const LoginScreen(),
    JourneyScreen.routeName: (context) => const JourneyScreen(),
  };

  static Route<dynamic> onGenerateRoute(RouteSettings settings) {
    switch (settings.name) {
      default:
        return MaterialPageRoute(
          builder: (_) => const Scaffold(
            body: Center(child: Text('Page not found')),
          ),
        );
    }
  }
}