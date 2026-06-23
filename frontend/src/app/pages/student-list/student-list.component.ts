import { Component, OnInit } from '@angular/core';
import { FormsModule } from '@angular/forms';
import { NgForOf, NgIf } from '@angular/common';
import { ApiService } from '../../core/api.service';
import { Student } from '../../core/models';

@Component({
  selector: 'app-student-list',
  standalone: true,
  imports: [FormsModule, NgForOf, NgIf],
  template: `
    <div class="toolbar">
      <div>
        <h1>Etudiants</h1>
        <p>Creation et consultation des etudiants de test.</p>
      </div>
    </div>

    <section class="form-panel">
      <div class="form-grid">
        <label>Nom <input [(ngModel)]="form.nom"></label>
        <label>Prenom <input [(ngModel)]="form.prenom"></label>
        <label>Email <input type="email" [(ngModel)]="form.email"></label>
        <label>Matricule <input [(ngModel)]="form.matricule"></label>
      </div>
      <div class="toolbar" style="padding: 0 18px 18px">
        <p class="form-error" *ngIf="message">{{ message }}</p>
        <button class="btn primary" type="button" (click)="create()">Ajouter</button>
      </div>
    </section>

    <div class="table-wrap" style="margin-top: 14px">
      <table>
        <thead>
          <tr>
            <th>Matricule</th>
            <th>Nom</th>
            <th>Prenom</th>
            <th>Email</th>
          </tr>
        </thead>
        <tbody>
          <tr *ngFor="let student of students">
            <td>{{ student.matricule }}</td>
            <td>{{ student.nom }}</td>
            <td>{{ student.prenom }}</td>
            <td>{{ student.email }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  `,
})
export class StudentListComponent implements OnInit {
  students: Student[] = [];
  message = '';
  form: Partial<Student> = {
    nom: '',
    prenom: '',
    email: '',
    matricule: '',
  };

  constructor(private readonly api: ApiService) {}

  ngOnInit(): void {
    this.load();
  }

  create(): void {
    this.message = '';
    this.api.createStudent(this.form).subscribe({
      next: () => {
        this.form = { nom: '', prenom: '', email: '', matricule: '' };
        this.load();
      },
      error: (error) => this.message = error?.error?.message || 'Creation etudiant impossible.',
    });
  }

  private load(): void {
    this.api.students().subscribe((page) => this.students = page.data);
  }
}
