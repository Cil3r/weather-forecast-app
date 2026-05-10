import { Component, OnInit, ChangeDetectorRef } from '@angular/core';
import { CommonModule } from '@angular/common';
import { FormsModule } from '@angular/forms';
import { TranslateModule } from '@ngx-translate/core';
import { WeatherService } from '../../services/weather';
import { Navbar } from '../../components/navbar/navbar';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [CommonModule, FormsModule, TranslateModule, Navbar],
  templateUrl: './dashboard.html',
  styleUrl: './dashboard.scss'
})
export class Dashboard implements OnInit {
  city = '';
  weather: any = null;
  forecast: any[] = [];
  favorites: any[] = [];
  history: any[] = [];
  error = '';
  loading = false;
  activeTab = 'search';
  favoriteSuccess = false;
  private chart: Chart | null = null;

  constructor(private weatherService: WeatherService, private cdr: ChangeDetectorRef) {}

  ngOnInit() {
    this.loadFavorites();
    this.loadHistory();
  }

  search() {
    if (!this.city.trim()) return;
    this.error = '';
    this.loading = true;
    this.weather = null;
    this.forecast = [];
    this.destroyChart();
    this.cdr.detectChanges();

    this.weatherService.getWeather(this.city).subscribe({
      next: (data) => {
        this.weather = data;
        this.loading = false;
        this.loadForecast();
        this.loadHistory();
        this.cdr.detectChanges();
      },
      error: () => {
        this.error = 'CITY_NOT_FOUND';
        this.loading = false;
        this.cdr.detectChanges();
      }
    });
  }

  loadForecast() {
    this.weatherService.getForecast(this.city).subscribe({
      next: (data) => {
        this.forecast = data.list.filter((_: any, i: number) => i % 8 === 0).slice(0, 5);
        this.cdr.detectChanges();
        setTimeout(() => this.renderChart(), 100);
      }
    });
  }

  renderChart() {
    this.destroyChart();
    const canvas = document.getElementById('forecastChart') as HTMLCanvasElement;
    if (!canvas || this.forecast.length === 0) return;

    const labels = this.forecast.map(d => this.getDay(d.dt));
    const temps = this.forecast.map(d => Math.round(d.main.temp));

    this.chart = new Chart(canvas, {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Temperatura (°C)',
          data: temps,
          borderColor: '#185FA5',
          backgroundColor: 'rgba(24, 95, 165, 0.1)',
          borderWidth: 2.5,
          pointBackgroundColor: '#185FA5',
          pointRadius: 5,
          tension: 0.4,
          fill: true
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: ctx => ` ${ctx.parsed.y}°C`
            }
          }
        },
        scales: {
          y: {
            ticks: { callback: val => `${val}°C` },
            grid: { color: 'rgba(0,0,0,0.05)' }
          },
          x: {
            grid: { display: false }
          }
        }
      }
    });
  }

  destroyChart() {
    if (this.chart) {
      this.chart.destroy();
      this.chart = null;
    }
  }

  loadFavorites() {
    this.weatherService.getFavorites().subscribe({
      next: (data) => {
        this.favorites = data;
        this.cdr.detectChanges();
      }
    });
  }

  loadHistory() {
    this.weatherService.getHistory().subscribe({
      next: (data) => {
        this.history = data;
        this.cdr.detectChanges();
      }
    });
  }

  addFavorite() {
    if (!this.weather) return;
    this.weatherService.addFavorite({
      name: this.weather.name,
      country: this.weather.sys.country,
      lat: this.weather.coord.lat,
      lon: this.weather.coord.lon
    }).subscribe({
      next: () => {
        this.loadFavorites();
        this.favoriteSuccess = true;
        this.cdr.detectChanges();
        setTimeout(() => {
          this.favoriteSuccess = false;
          this.cdr.detectChanges();
        }, 3000);
      }
    });
  }

  removeFavorite(id: number) {
    this.weatherService.removeFavorite(id).subscribe({
      next: () => this.loadFavorites()
    });
  }

  searchFavorite(name: string) {
    this.city = name;
    this.search();
    this.activeTab = 'search';
  }

  clearHistory() {
    this.weatherService.clearHistory().subscribe({
      next: () => this.loadHistory()
    });
  }

  exportCSV() {
    this.weatherService.exportCSV();
  }

  getWeatherIcon(code: string): string {
    return `https://openweathermap.org/img/wn/${code}@2x.png`;
  }

  getDay(dt: number): string {
    return new Date(dt * 1000).toLocaleDateString('pt-PT', { weekday: 'short', day: '2-digit', month: '2-digit' });
  }
}