import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:railmate_app/features/auth/providers/auth_provider.dart';
import 'package:railmate_app/core/services/api_service.dart';
import 'package:railmate_app/features/journey/screens/journey_screen.dart';

class LoginScreen extends StatelessWidget {
  static const String routeName = '/login';
  const LoginScreen({super.key});

  @override
  Widget build(BuildContext context) {
    final authProvider = Provider.of<AuthProvider>(context);

    return Scaffold(
      appBar: AppBar(title: const Text('RailMate Login')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            TextField(
              decoration: const InputDecoration(labelText: 'Email'),
              onChanged: (val) => authProvider.email = val,
            ),
            TextField(
              decoration: const InputDecoration(labelText: 'Password'),
              obscureText: true,
              onChanged: (val) => authProvider.password = val,
            ),
            const SizedBox(height: 20),
            ElevatedButton(
              onPressed: () async {
                final apiService = ApiService();
                final token = await apiService.login(
                  authProvider.email, 
                  authProvider.password
                );

                if (token != null) {
                  Navigator.pushReplacementNamed(context, JourneyScreen.routeName);
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Login Successful!')),
                  );
                } else {
                  ScaffoldMessenger.of(context).showSnackBar(
                    const SnackBar(content: Text('Invalid email or password')),
                  );
                }
              },
              child: const Text('Login'),
            ),
          ],
        ),
      ),
    );
  }
}