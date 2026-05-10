import { Injectable } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Observable } from 'rxjs';

@Injectable({ providedIn: 'root' })
export class WeatherService {
  private apiUrl = 'http://localhost/backend/api';

  constructor(private http: HttpClient) {}

  getWeather(city: string): Observable<any> {
    return this.http.get(`${this.apiUrl}/weather?city=${city}`);
  }

  getForecast(city: string): Observable<any> {
    return this.http.get(`${this.apiUrl}/weather/forecast?city=${city}`);
  }

  getHistory(): Observable<any> {
    return this.http.get(`${this.apiUrl}/weather/history`);
  }

  clearHistory(): Observable<any> {
    return this.http.delete(`${this.apiUrl}/weather/history`);
  }

  getFavorites(): Observable<any> {
    return this.http.get(`${this.apiUrl}/cities`);
  }

  addFavorite(city: any): Observable<any> {
    return this.http.post(`${this.apiUrl}/cities`, city);
  }

  removeFavorite(id: number): Observable<any> {
    return this.http.delete(`${this.apiUrl}/cities/${id}`);
  }

  exportCSV(): void {
    const token = localStorage.getItem('token');
    window.open(`${this.apiUrl}/weather/export?token=${token}`, '_blank');
  }
}