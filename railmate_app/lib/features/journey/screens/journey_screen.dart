import 'package:flutter/material.dart';

class JourneyScreen extends StatelessWidget {
  static const String routeName = '/start-journey';
  const JourneyScreen({super.key});

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Start Your Journey')),
      body: const Center(
        child: Text('Welcome! You are logged in.'),
      ),
    );
  }
}