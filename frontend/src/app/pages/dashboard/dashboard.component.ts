import { Component, OnInit } from '@angular/core';
import { AsyncPipe, NgIf } from '@angular/common';
import { catchError, Observable, of } from 'rxjs';
import { ApiService } from '../../core/api.service';
import { Dashboard } from '../../core/models';

@Component({
  selector: 'app-dashboard',
  standalone: true,
  imports: [AsyncPipe, NgIf],
  template: `
    <section class="hero-panel">
      <div>
        <span class="eyebrow">Tableau de bord</span>
        <h1>Gestion des cours hybrides</h1>
        <p>Vue operationnelle des seances, presences et alertes techniques.</p>
      </div>
      <div class="hero-actions">
        <a class="btn hero-btn" href="/cours">Voir les cours</a>
        <a class="btn hero-btn ghost" href="/cours/nouveau">Nouveau cours</a>
      </div>
    </section>

    <section class="grid" *ngIf="dashboard$ | async as dashboard">
      <article class="metric-card blue">
        <span class="metric-icon">C</span>
        <small>Cours du jour</small>
        <div class="kpi">{{ dashboard.cours_du_jour }}</div>
      </article>
      <article class="metric-card green">
        <span class="metric-icon">P</span>
        <small>Presences calculees</small>
        <div class="kpi">{{ dashboard.presences_du_jour }}</div>
      </article>
      <article class="metric-card amber">
        <span class="metric-icon">A</span>
        <small>Alertes techniques</small>
        <div class="kpi">{{ dashboard.alertes_techniques.length }}</div>
      </article>
    </section>

    <section class="workspace-panel">
      <div class="panel-header">
        <div>
          <h2>Raccourcis</h2>
          <p>Actions principales pour suivre les seances.</p>
        </div>
      </div>
      <div class="quick-grid">
        <a class="quick-card" href="/cours"><strong>Planification</strong><span>Consulter et modifier les cours</span></a>
        <a class="quick-card" href="/scan"><strong>QR attendance</strong><span>Interface de scan et validation</span></a>
        <a class="quick-card" href="/biostar"><strong>Biostar</strong><span>Parametrage des sources de pointage</span></a>
      </div>
    </section>
  `,
})
export class DashboardComponent implements OnInit {
  dashboard$!: Observable<Dashboard>;

  constructor(private readonly api: ApiService) {}

  ngOnInit(): void {
    this.dashboard$ = this.api.dashboard().pipe(
      catchError(() => of({
        cours_du_jour: 0,
        presences_du_jour: 0,
        alertes_techniques: [],
      })),
    );
  }
}
