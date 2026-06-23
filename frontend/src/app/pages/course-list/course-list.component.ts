import { Component, OnInit } from '@angular/core';
import { DatePipe, NgForOf } from '@angular/common';
import { RouterLink } from '@angular/router';
import { ApiService } from '../../core/api.service';
import { HybridCourse } from '../../core/models';

@Component({
  selector: 'app-course-list',
  standalone: true,
  imports: [DatePipe, NgForOf, RouterLink],
  template: `
    <div class="toolbar">
      <div>
        <h1>Cours hybrides</h1>
        <p>Planification, archivage et acces au suivi live.</p>
      </div>
      <a class="btn primary" routerLink="/cours/nouveau">Nouveau cours</a>
    </div>

    <div class="filter-panel">
      <label>Recherche <input placeholder="Nom du cours ou enseignant"></label>
      <label>Date <input type="date"></label>
      <label>Mode
        <select>
          <option>Tous</option>
          <option>Normal</option>
          <option>Bi-check</option>
        </select>
      </label>
      <button class="btn dark" type="button">Filtrer</button>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Cours</th>
            <th>Date</th>
            <th>Mode</th>
            <th>Tracking</th>
            <th>Enseignant</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr *ngFor="let course of courses">
            <td><strong>{{ course.name }}</strong></td>
            <td>{{ course.date | date:'dd/MM/yyyy' }} {{ course.heure_debut }}</td>
            <td><span class="badge">{{ course.attendance_mode }}</span></td>
            <td>{{ course.tracking_method }}</td>
            <td>{{ course.enseignant_name || course.enseignant_id }}</td>
            <td class="actions">
              <a class="btn" [routerLink]="['/cours', course.id, 'presence']">Presence</a>
              <a class="btn" [routerLink]="['/cours', course.id, 'etudiants']">Gerer etudiants</a>
              <a class="btn" [routerLink]="['/cours', course.id, 'modifier']">Modifier</a>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  `,
})
export class CourseListComponent implements OnInit {
  courses: HybridCourse[] = [];

  constructor(private readonly api: ApiService) {}

  ngOnInit(): void {
    this.api.courses().subscribe((page) => this.courses = page.data);
  }
}
