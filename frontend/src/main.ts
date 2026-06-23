import { bootstrapApplication } from '@angular/platform-browser';
import { provideHttpClient, withInterceptors } from '@angular/common/http';
import { provideRouter, Routes } from '@angular/router';
import { AppComponent } from './app/app.component';
import { authInterceptor } from './app/core/auth.interceptor';
import { DashboardComponent } from './app/pages/dashboard/dashboard.component';
import { CourseListComponent } from './app/pages/course-list/course-list.component';
import { CourseFormComponent } from './app/pages/course-form/course-form.component';
import { AttendanceLiveComponent } from './app/pages/attendance-live/attendance-live.component';
import { QrScannerComponent } from './app/pages/qr-scanner/qr-scanner.component';
import { BiostarConfigComponent } from './app/pages/biostar-config/biostar-config.component';
import { StudentListComponent } from './app/pages/student-list/student-list.component';
import { CourseStudentsComponent } from './app/pages/course-students/course-students.component';

const routes: Routes = [
  { path: '', component: DashboardComponent },
  { path: 'cours', component: CourseListComponent },
  { path: 'cours/nouveau', component: CourseFormComponent },
  { path: 'cours/:id/modifier', component: CourseFormComponent },
  { path: 'cours/:id/etudiants', component: CourseStudentsComponent },
  { path: 'cours/:id/presence', component: AttendanceLiveComponent },
  { path: 'etudiants', component: StudentListComponent },
  { path: 'scan', component: QrScannerComponent },
  { path: 'biostar', component: BiostarConfigComponent },
];

bootstrapApplication(AppComponent, {
  providers: [provideRouter(routes), provideHttpClient(withInterceptors([authInterceptor]))],
}).catch((error) => console.error(error));
