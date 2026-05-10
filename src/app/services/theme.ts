import { Injectable } from '@angular/core';
import { BehaviorSubject } from 'rxjs';

@Injectable({ providedIn: 'root' })
export class ThemeService {
  private darkMode = new BehaviorSubject<boolean>(this.getStored());
  darkMode$ = this.darkMode.asObservable();

  constructor() {
    this.apply(this.darkMode.value);
  }

  toggle(): void {
    const next = !this.darkMode.value;
    this.darkMode.next(next);
    localStorage.setItem('darkMode', String(next));
    this.apply(next);
  }

  isDark(): boolean {
    return this.darkMode.value;
  }

  private apply(dark: boolean): void {
    document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
  }

  private getStored(): boolean {
    return localStorage.getItem('darkMode') === 'true';
  }
}