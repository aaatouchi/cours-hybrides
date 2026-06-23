import { Component, OnInit } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { NgForOf, NgIf } from '@angular/common';
import { ActivatedRoute, RouterLink } from '@angular/router';
import { ApiService } from '../../core/api.service';
import { Student } from '../../core/models';

@Component({
  selector: 'app-course-students',
  standalone: true,
  imports: [FormsModule, NgForOf, NgIf, RouterLink],
  template: `
    <div class="toolbar">
      <div>
        <h1>Gerer etudiants</h1>
        <p>Selectionner les etudiants affectes a ce cours.</p>
      </div>
      <a class="btn" [routerLink]="['/cours', courseId, 'presence']">Presence live</a>
    </div>

    <section class="workspace-panel">
      <p class="form-error" *ngIf="message">{{ message }}</p>
      <div class="student-check-grid">
        <label class="check-row" *ngFor="let student of students">
          <input type="checkbox" [checked]="selectedIds.has(student.id)" (change)="toggle(student.id, $event)">
          <span>
            <strong>{{ student.nom }} {{ student.prenom }}</strong>
            <small>{{ student.matricule }} - {{ student.email }}</small>
          </span>
        </label>
      </div>
      <div class="toolbar" style="margin-top: 16px">
        <button class="btn primary" type="button" (click)="save()">Enregistrer affectation</button>
      </div>
    </section>
  `,
})
export class CourseStudentsComponent implements OnInit {
  courseId!: number;
  students: Student[] = [];
  selectedIds = new Set<number>();
  message = '';

  constructor(private readonly route: ActivatedRoute, private readonly api: ApiService) {}

  ngOnInit(): void {
    this.courseId = Number(this.route.snapshot.paramMap.get('id'));
    this.api.students({ per_page: 100 }).subscribe((page) => this.students = page.data);
    this.api.courseStudents(this.courseId).subscribe((response) => {
      this.selectedIds = new Set(response.data.map((student) => student.id));
    });
  }

  toggle(id: number, event: Event): void {
    const checked = (event.target as HTMLInputElement).checked;
    checked ? this.selectedIds.add(id) : this.selectedIds.delete(id);
  }

  save(): void {
    this.message = '';
    this.api.syncCourseStudents(this.courseId, Array.from(this.selectedIds)).subscribe({
      next: (response) => {
        this.selectedIds = new Set(response.data.map((student) => student.id));
        this.message = 'Affectation enregistree.';
      },
      error: (error) => this.message = error?.error?.message || 'Affectation impossible.',
    });
  }
}
