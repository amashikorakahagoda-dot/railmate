import 'dart:html' as html;

class ApiService {
  // API Base URL එක window.process.env එකෙන් ගන්න
  static String get baseUrl {
    if (html.window.process != null && html.window.process!.env != null) {
      return html.window.process!.env!['API_BASE_URL'] ?? 'http://10.0.2.2:8000/api/v1';
    }
    // Default URL එක (එක විදියට ආරක්ෂිතව)
    return 'http://10.0.2.2:8000/api/v1';
  }
}