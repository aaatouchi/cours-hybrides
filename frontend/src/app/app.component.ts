import { Component } from '@angular/core';
import { RouterLink, RouterLinkActive, RouterOutlet } from '@angular/router';

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [RouterLink, RouterLinkActive, RouterOutlet],
  template: `
    <div class="shell">
      <aside class="sidebar">
        <div class="brand">
          <span class="brand-mark">CH</span>
          <span>
            <strong>Cours Hybrides</strong>
            <small>UM6SS Admin</small>
          </span>
        </div>
        <nav class="nav">
          <a routerLink="/" routerLinkActive="active" [routerLinkActiveOptions]="{ exact: true }"><span>01</span>Dashboard</a>
          <a routerLink="/cours" routerLinkActive="active"><span>02</span>Cours hybrides</a>
          <a routerLink="/cours/nouveau" routerLinkActive="active"><span>03</span>Nouveau cours</a>
          <a routerLink="/etudiants" routerLinkActive="active"><span>04</span>Etudiants</a>
          <a routerLink="/biostar" routerLinkActive="active"><span>05</span>Config Biostar</a>
          <a routerLink="/scan" routerLinkActive="active"><span>06</span>Scanner QR</a>
        </nav>
        <div class="sidebar-footer">
          <span class="status-dot"></span>
          <div>
            <strong>Local</strong>
            <small>API v1 connectee</small>
          </div>
        </div>
      </aside>
      <main class="content">
        <router-outlet />
      </main>
    </div>
  `,
})
export class AppComponent {}
