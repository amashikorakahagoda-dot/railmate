import 'dart:convert';
import 'package:http/http.dart' as http;

class ApiService {
  // 👇 Phone/Real Device එක සඳහා ඔබේ PC IP එක දාන්න
  static const String baseUrl = 'http://192.168.8.101:8000/api/v1';

  // Login Function
  Future<String?> login(String email, String password) async {
    final url = Uri.parse('$baseUrl/login');
    print('Attempting to connect to: $url'); // Console එකේ පෙන්වන්න

    try {
      final response = await http.post(
        url,
        headers: {'Content-Type': 'application/json'},
        body: jsonEncode({'email': email, 'password': password}),
      );

      print('Response Status: ${response.statusCode}'); // Status එක බලන්න

      if (response.statusCode == 200) {
        final data = jsonDecode(response.body);
        return data['data']['token']; 
      } else {
        print('Error Body: ${response.body}');
        return null;
      }
    } catch (e) {
      print('Connection Error: $e');
      return null;
    }
  }
}