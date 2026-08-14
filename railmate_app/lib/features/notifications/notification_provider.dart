import 'package:flutter/material.dart';

class NotificationProvider extends ChangeNotifier {
  String _lastNotification = '';

  String get lastNotification => _lastNotification;

  void setNotification(String message) {
    _lastNotification = message;
    notifyListeners();
  }
}