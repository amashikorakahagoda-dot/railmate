import 'package:flutter/material.dart';

class ProfileProvider extends ChangeNotifier {
  // Profile Provider Logic
  String _userName = 'Passenger';
  
  String get userName => _userName;
  
  void updateUserName(String name) {
    _userName = name;
    notifyListeners();
  }
}