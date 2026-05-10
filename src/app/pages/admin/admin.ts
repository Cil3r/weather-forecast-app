import { Component, OnInit, ChangeDetectorRef } from '@angular/core';
import { CommonModule } from '@angular/common';
import { TranslateModule } from '@ngx-translate/core';
import { HttpClient } from '@angular/common/http';
import { Navbar } from '../../components/navbar/navbar';

@Component({
  selector: 'app-admin',
  standalone: true,
  imports: [CommonModule, TranslateModule, Navbar],
  templateUrl: './admin.html',
  styleUrl: './admin.scss'
})
export class Admin implements OnInit {
  users: any[] = [];
  loading = false;
  private apiUrl = 'http://localhost/backend/api';

  constructor(
    private http: HttpClient,
    private cdr: ChangeDetectorRef  // ← ADICIONADO
  ) {}

  ngOnInit() {
    this.loadUsers();
  }

  loadUsers() {
    this.loading = true;
    this.cdr.detectChanges();  // ← ADICIONADO
    this.http.get(`${this.apiUrl}/admin/users`).subscribe({
      next: (data: any) => {
        this.users = data;
        this.loading = false;
        this.cdr.detectChanges();  // ← ADICIONADO
      }
    });
  }

  deleteUser(id: number) {
    if (!confirm('Eliminar utilizador?')) return;
    this.http.delete(`${this.apiUrl}/admin/users/${id}`).subscribe({
      next: () => {
        this.loadUsers();
        this.cdr.detectChanges();  // ← ADICIONADO
      }
    });
  }
}