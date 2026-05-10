import { Component, OnInit, ChangeDetectorRef } from '@angular/core';
import { Router, RouterLink } from '@angular/router';
import { TranslateModule, TranslateService } from '@ngx-translate/core';
import { CommonModule } from '@angular/common';
import { AuthService } from '../../services/auth';
import { ThemeService } from '../../services/theme';

@Component({
  selector: 'app-navbar',
  standalone: true,
  imports: [CommonModule, TranslateModule, RouterLink],
  templateUrl: './navbar.html',
  styleUrl: './navbar.scss'
})
export class Navbar implements OnInit {
  isDark = false;
  currentLang = 'pt';
  isAdmin = false;
  userName = '';

  constructor(
    private auth: AuthService,
    private theme: ThemeService,
    private translate: TranslateService,
    private router: Router,
    private cdr: ChangeDetectorRef  // ← ADICIONADO
  ) {}

  ngOnInit() {
    this.theme.darkMode$.subscribe(d => {
      this.isDark = d;
      this.cdr.detectChanges();  // ← ADICIONADO
    });
    const user = this.auth.getUser();
    if (user) {
      this.userName = user.name;
      this.isAdmin = user.role === 'admin';
      this.currentLang = user.language || 'pt';
      this.translate.use(this.currentLang);
      this.cdr.detectChanges();  // ← ADICIONADO
    }
  }

  toggleTheme() {
    this.theme.toggle();
  }

toggleLang() {
  this.currentLang = this.currentLang === 'pt' ? 'en' : 'pt';
  this.translate.use(this.currentLang);
  this.auth.updateLanguage(this.currentLang).subscribe({
    next: () => this.cdr.detectChanges(),
    error: () => console.error('Erro ao guardar idioma')
  });
  this.cdr.detectChanges();
}

  logout() {
    this.auth.logout();
    this.router.navigate(['/login']);
  }
}