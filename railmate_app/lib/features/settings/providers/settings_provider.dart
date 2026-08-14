import 'package:flutter/material.dart';

class SettingsProvider extends ChangeNotifier {
  // Settings Provider Logic
  bool _isDarkMode = false;
  
  bool get isDarkMode => _isDarkMode;
  
  void toggleDarkMode() {
    _isDarkMode = !_isDarkMode;
    notifyListeners();
  }
}