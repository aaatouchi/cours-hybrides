import { Component, OnInit } from '@angular/core';
import { NgIf } from '@angular/common';
import { FormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { ActivatedRoute, Router } from '@angular/router';
import { ApiService } from '../../core/api.service';

@Component({
  selector: 'app-course-form',
  standalone: true,
  imports: [NgIf, ReactiveFormsModule],
  template: `
    <div class="toolbar">
      <div>
        <h1>{{ courseId ? 'Modifier le cours' : 'Créer un cours' }}</h1>
        <p>Configuration des fenêtres, du mode et des salles.</p>
      </div>
    </div>

    <form class="form-panel" [formGroup]="form" (ngSubmit)="save()">
      <div class="form-grid">
        <label>Intitulé <input formControlName="name"></label>
        <label>Date <input type="date" formControlName="date"></label>
        <label>Ouverture pointage <input type="time" formControlName="pointage_start_hour"></label>
        <label>Début officiel <input type="time" formControlName="heure_debut"></label>
        <label>Fin <input type="time" formControlName="heure_fin"></label>
        <label>Tolérance minutes <input type="number" formControlName="tolerance"></label>
        <label>Mode
          <select formControlName="attendance_mode">
            <option value="normal">Normal</option>
            <option value="bicheck">Bi-check</option>
          </select>
        </label>
        <label *ngIf="form.value.attendance_mode === 'bicheck'">Fenêtre sortie minutes <input type="number" formControlName="exit_capture_window"></label>
        <label>Méthode tracking
          <select formControlName="tracking_method">
            <option value="biostar">Biostar</option>
            <option value="qr_code">QR Code</option>
          </select>
        </label>
        <label>Année universitaire <input formControlName="annee_universitaire"></label>
        <label>Établissement ID <input type="number" formControlName="etablissement_id"></label>
        <label>Ville ID <input type="number" formControlName="ville_id"></label>
        <label>Promotion ID <input type="number" formControlName="promotion_id"></label>
        <label>Type cours ID <input type="number" formControlName="type_cours_id"></label>
        <label>Enseignant ID <input type="number" formControlName="enseignant_id"></label>
        <label>Nom enseignant <input formControlName="enseignant_name"></label>
        <label class="full">Salles IDs séparés par virgule <input formControlName="salles_ids_text"></label>
      </div>
      <div class="toolbar" style="padding: 0 18px 18px">
        <p class="form-error" *ngIf="errorMessage">{{ errorMessage }}</p>
        <p class="form-error" *ngIf="form.invalid && submitted">{{ missingFieldsMessage }}</p>
        <button class="btn primary" type="submit" [disabled]="saving">
          {{ saving ? 'Enregistrement...' : 'Enregistrer' }}
        </button>
      </div>
    </form>
  `,
})
export class CourseFormComponent implements OnInit {
  courseId?: number;
  errorMessage = '';
  submitted = false;
  saving = false;
  form = this.fb.group({
    name: ['', Validators.required],
    date: ['', Validators.required],
    pointage_start_hour: ['08:00', Validators.required],
    heure_debut: ['08:30', Validators.required],
    heure_fin: ['10:30', Validators.required],
    tolerance: [15, [Validators.required, Validators.min(0)]],
    attendance_mode: ['normal', Validators.required],
    exit_capture_window: [30],
    tracking_method: ['biostar', Validators.required],
    annee_universitaire: ['2025-2026', Validators.required],
    etablissement_id: [1, Validators.required],
    ville_id: [1],
    promotion_id: [1, Validators.required],
    type_cours_id: [1, Validators.required],
    enseignant_id: [1, Validators.required],
    enseignant_name: [''],
    salles_ids_text: ['1', Validators.required],
  });

  constructor(
    private readonly fb: FormBuilder,
    private readonly route: ActivatedRoute,
    private readonly router: Router,
    private readonly api: ApiService,
  ) {}

  ngOnInit(): void {
    const id = Number(this.route.snapshot.paramMap.get('id'));
    if (id) {
      this.courseId = id;
      this.api.course(id).subscribe((course) => this.form.patchValue(course as never));
    }
  }

  save(): void {
    this.errorMessage = '';
    this.submitted = true;
    if (this.form.invalid) {
      this.form.markAllAsTouched();
      return;
    }

    this.saving = true;
    const value = this.form.getRawValue();
    const sallesIds = String(value.salles_ids_text).split(',').map((id) => Number(id.trim())).filter(Boolean);
    this.api.saveCourse({ ...value, salles_ids: sallesIds, group_ids: [] } as never, this.courseId)
      .subscribe({
        next: (course) => this.router.navigate(['/cours', course.id, 'presence']),
        error: (error) => {
          this.saving = false;
          this.errorMessage = error?.error?.message || 'Enregistrement impossible. Verifiez les champs et la base de donnees.';
        },
      });
  }

  get missingFieldsMessage(): string {
    const labels: Record<string, string> = {
      name: 'Intitule',
      date: 'Date',
      pointage_start_hour: 'Ouverture pointage',
      heure_debut: 'Debut officiel',
      heure_fin: 'Fin',
      tolerance: 'Tolerance',
      attendance_mode: 'Mode',
      tracking_method: 'Methode tracking',
      annee_universitaire: 'Annee universitaire',
      etablissement_id: 'Etablissement ID',
      promotion_id: 'Promotion ID',
      type_cours_id: 'Type cours ID',
      enseignant_id: 'Enseignant ID',
      salles_ids_text: 'Salles IDs',
    };

    const missing = Object.entries(this.form.controls)
      .filter(([, control]) => control.invalid)
      .map(([key]) => labels[key] || key);

    return missing.length ? `Champs obligatoires manquants: ${missing.join(', ')}` : '';
  }
}
