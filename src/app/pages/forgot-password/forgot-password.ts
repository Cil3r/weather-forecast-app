import { Component, ChangeDetectorRef } from '@angular/core';
import { RouterLink } from '@angular/router';
import { FormsModule } from '@angular/forms';
import { CommonModule } from '@angular/common';
import { TranslateModule } from '@ngx-translate/core';
import { AuthService } from '../../services/auth';

@Component({
  selector: 'app-forgot-password',
  standalone: true,
  imports: [CommonModule, FormsModule, TranslateModule, RouterLink],
  templateUrl: './forgot-password.html',
  styleUrl: './forgot-password.scss'
})
export class ForgotPassword {
  email = '';
  token = '';
  newPassword = '';
  error = '';
  success = '';
  loading = false;
  step = 1;

  constructor(
    private auth: AuthService,
    private cdr: ChangeDetectorRef  // ← ADICIONADO
  ) {}

  sendReset() {
    this.error = '';
    this.loading = true;
    this.cdr.detectChanges();  // ← ADICIONADO
    this.auth.forgotPassword(this.email).subscribe({
      next: (res: any) => {
        this.token = res.token;
        this.step = 2;
        this.loading = false;
        this.cdr.detectChanges();  // ← ADICIONADO
      },
      error: () => {
        this.error = 'Erro ao enviar. Verifique o email.';
        this.loading = false;
        this.cdr.detectChanges();  // ← ADICIONADO
      }
    });
  }

  resetPassword() {
    this.error = '';
    this.loading = true;
    this.cdr.detectChanges();  // ← ADICIONADO
    this.auth.resetPassword(this.token, this.newPassword).subscribe({
      next: () => {
        this.success = 'Senha alterada com sucesso!';
        this.step = 3;
        this.loading = false;
        this.cdr.detectChanges();  // ← ADICIONADO
      },
      error: () => {
        this.error = 'Token inválido ou expirado.';
        this.loading = false;
        this.cdr.detectChanges();  // ← ADICIONADO
      }
    });
  }
}