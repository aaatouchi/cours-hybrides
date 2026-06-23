import { Component } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { NgIf } from '@angular/common';
import { ApiService } from '../../core/api.service';

@Component({
  selector: 'app-qr-scanner',
  standalone: true,
  imports: [FormsModule, NgIf],
  template: `
    <div class="toolbar">
      <div>
        <h1>Scanner QR</h1>
        <p>Interface mobile web étudiant.</p>
      </div>
    </div>

    <section class="form-panel">
      <div class="form-grid">
        <label>Token QR <input maxlength="64" [(ngModel)]="token"></label>
        <label>Student ID <input type="number" [(ngModel)]="studentId"></label>
      </div>
      <div class="toolbar" style="padding: 0 18px 18px">
        <button class="btn" type="button" (click)="generateDemoToken()">Generer token 64</button>
        <button class="btn primary" (click)="scan()">Valider</button>
      </div>
    </section>
    <p *ngIf="message">{{ message }}</p>
  `,
})
export class QrScannerComponent {
  token = '';
  studentId = 1;
  message = '';

  constructor(private readonly api: ApiService) {}

  scan(): void {
    if (this.token.length !== 64) {
      this.message = 'Le token QR doit contenir exactement 64 caracteres. Utilisez le token genere depuis Presence live.';
      return;
    }

    this.api.scanQr({ token: this.token, student_id: this.studentId }).subscribe({
      next: () => this.message = 'Presence enregistree.',
      error: (error) => this.message = error?.error?.message || 'Scan refuse.',
    });
  }

  generateDemoToken(): void {
    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    this.token = Array.from({ length: 64 }, () => chars[Math.floor(Math.random() * chars.length)]).join('');
    this.message = 'Token de format valide genere. Pour un scan accepte, utilisez le token reel cree depuis Presence live.';
  }
}
