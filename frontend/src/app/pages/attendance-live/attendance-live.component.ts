import { Component, OnDestroy, OnInit } from '@angular/core';
import { DatePipe, NgForOf, NgIf } from '@angular/common';
import { ActivatedRoute } from '@angular/router';
import { interval, Subject, switchMap, takeUntil } from 'rxjs';
import { ApiService } from '../../core/api.service';
import { AttendanceResponse, HybridCourse } from '../../core/models';

@Component({
  selector: 'app-attendance-live',
  standalone: true,
  imports: [DatePipe, NgForOf, NgIf],
  template: `
    <div class="toolbar">
      <div>
        <h1>Présence live</h1>
        <p>Suivi temps réel des entrées, sorties et statuts.</p>
      </div>
      <div>
        <button class="btn" (click)="refresh()">Recalculer</button>
        <button class="btn primary" (click)="generateQr()" [disabled]="!canGenerateQr">Générer QR</button>
      </div>
    </div>

    <p class="info-message" *ngIf="course && !canGenerateQr">
      Ce cours utilise la methode {{ course.tracking_method }}. Pour generer un QR, creez ou modifiez le cours avec Methode tracking = QR Code.
    </p>

    <section class="grid" *ngIf="attendance as live">
      <article class="card"><span>Attendus</span><div class="kpi">{{ live.kpi.total_attendus }}</div></article>
      <article class="card"><span>Présents</span><div class="kpi">{{ live.kpi.presents }}</div></article>
      <article class="card"><span>Retards</span><div class="kpi">{{ live.kpi.retards }}</div></article>
      <article class="card"><span>Absents</span><div class="kpi">{{ live.kpi.absents + live.kpi.pending_entry + live.kpi.pending_exit }}</div></article>
    </section>

    <div class="card" *ngIf="qrPayload">
      <div class="qr-session">
        <img *ngIf="qrImageUrl" [src]="qrImageUrl" alt="QR attendance">
        <div>
          <strong>Session QR active</strong>
          <p>{{ qrPayload }}</p>
          <p><strong>Token:</strong> {{ qrToken }}</p>
        </div>
      </div>
    </div>
    <p class="form-error" *ngIf="qrMessage">{{ qrMessage }}</p>

    <div class="table-wrap" *ngIf="attendance as live">
      <table>
        <thead>
          <tr>
            <th>Étudiant</th>
            <th>Statut</th>
            <th>Entrée</th>
            <th>Sortie</th>
            <th>Device</th>
            <th>Source</th>
          </tr>
        </thead>
        <tbody>
          <tr *ngFor="let state of live.data">
            <td>{{ state.etudiant?.matricule }} - {{ state.etudiant?.last_name }} {{ state.etudiant?.first_name }}</td>
            <td><span class="badge" [class]="state.status">{{ state.status }}</span></td>
            <td>{{ state.punch_in | date:'HH:mm:ss' }}</td>
            <td>{{ state.punch_out | date:'HH:mm:ss' }}</td>
            <td>{{ state.device_name }}</td>
            <td>{{ state.source }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  `,
})
export class AttendanceLiveComponent implements OnInit, OnDestroy {
  attendance?: AttendanceResponse;
  course?: HybridCourse;
  qrPayload = '';
  qrToken = '';
  qrImageUrl = '';
  qrMessage = '';
  private courseId!: number;
  private readonly destroy$ = new Subject<void>();

  constructor(private readonly route: ActivatedRoute, private readonly api: ApiService) {}

  ngOnInit(): void {
    this.courseId = Number(this.route.snapshot.paramMap.get('id'));
    this.api.course(this.courseId).subscribe((course) => this.course = course);
    this.load();
    interval(30000).pipe(
      switchMap(() => this.api.attendance(this.courseId)),
      takeUntil(this.destroy$),
    ).subscribe((response) => this.attendance = response);
  }

  ngOnDestroy(): void {
    this.destroy$.next();
    this.destroy$.complete();
  }

  refresh(): void {
    this.api.recalculateAttendance(this.courseId).pipe(
      switchMap(() => this.api.attendance(this.courseId)),
    ).subscribe((response) => this.attendance = response);
  }

  generateQr(): void {
    this.qrMessage = '';
    if (!this.canGenerateQr) {
      this.qrMessage = 'Generation QR impossible: ce cours n est pas configure avec la methode QR Code.';
      return;
    }

    this.api.generateQr(this.courseId).subscribe({
      next: (qr) => {
        this.qrPayload = qr.payload;
        this.qrToken = qr.token;
        this.qrImageUrl = `data:image/svg+xml;base64,${qr.qr_svg}`;
      },
      error: (error) => {
        this.qrPayload = '';
        this.qrToken = '';
        this.qrImageUrl = '';
        this.qrMessage = error?.error?.message || 'Generation QR impossible. Le cours doit utiliser la methode qr_code.';
      },
    });
  }

  private load(): void {
    this.api.attendance(this.courseId).subscribe((response) => this.attendance = response);
  }

  get canGenerateQr(): boolean {
    return this.course?.tracking_method === 'qr_code';
  }
}
