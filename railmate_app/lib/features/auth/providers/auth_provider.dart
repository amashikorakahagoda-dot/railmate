import 'package:flutter/material.dart';

class AuthProvider extends ChangeNotifier {
  String _email = '';
  String _password = '';

  String get email => _email;
  set email(String val) { _email = val; notifyListeners(); }

  String get password => _password;
  set password(String val) { _password = val; notifyListeners(); }
}