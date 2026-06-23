import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { Observable } from 'rxjs';
import { AttendanceResponse, Dashboard, HybridCourse, Paginated, Student } from './models';

@Injectable({ providedIn: 'root' })
export class ApiService {
  private readonly baseUrl = '/api/v1';

  constructor(private readonly http: HttpClient) {}

  dashboard(): Observable<Dashboard> {
    return this.http.get<Dashboard>(`${this.baseUrl}/dashboard`);
  }

  courses(params: Record<string, string | number | undefined> = {}): Observable<Paginated<HybridCourse>> {
    return this.http.get<Paginated<HybridCourse>>(`${this.baseUrl}/hybrid-courses`, { params: this.clean(params) });
  }

  course(id: number): Observable<HybridCourse> {
    return this.http.get<HybridCourse>(`${this.baseUrl}/hybrid-courses/${id}`);
  }

  saveCourse(payload: Partial<HybridCourse> & { salles_ids: number[]; group_ids?: number[] }, id?: number): Observable<HybridCourse> {
    return id
      ? this.http.put<HybridCourse>(`${this.baseUrl}/hybrid-courses/${id}`, payload)
      : this.http.post<HybridCourse>(`${this.baseUrl}/hybrid-courses`, payload);
  }

  archiveCourse(id: number): Observable<HybridCourse> {
    return this.http.patch<HybridCourse>(`${this.baseUrl}/hybrid-courses/${id}/archive`, {});
  }

  attendance(id: number): Observable<AttendanceResponse> {
    return this.http.get<AttendanceResponse>(`${this.baseUrl}/hybrid-courses/${id}/attendance`);
  }

  recalculateAttendance(id: number): Observable<{ data: unknown[] }> {
    return this.http.post<{ data: unknown[] }>(`${this.baseUrl}/hybrid-courses/${id}/attendance/recalculate`, {});
  }

  generateQr(id: number): Observable<{ token: string; expires_at: string; payload: string; qr_svg: string }> {
    return this.http.post<{ token: string; expires_at: string; payload: string; qr_svg: string }>(`${this.baseUrl}/hybrid-courses/${id}/qr/generate`, {});
  }

  scanQr(payload: { token: string; etudiant_id?: number; student_id?: number }): Observable<unknown> {
    return this.http.post(`${this.baseUrl}/qr/scan`, payload);
  }

  students(params: Record<string, string | number | undefined> = {}): Observable<Paginated<Student>> {
    return this.http.get<Paginated<Student>>(`${this.baseUrl}/students`, { params: this.clean(params) });
  }

  createStudent(payload: Partial<Student>): Observable<Student> {
    return this.http.post<Student>(`${this.baseUrl}/students`, payload);
  }

  courseStudents(courseId: number): Observable<{ data: Student[] }> {
    return this.http.get<{ data: Student[] }>(`${this.baseUrl}/hybrid-courses/${courseId}/students`);
  }

  syncCourseStudents(courseId: number, studentIds: number[]): Observable<{ data: Student[] }> {
    return this.http.post<{ data: Student[] }>(`${this.baseUrl}/hybrid-courses/${courseId}/students`, { student_ids: studentIds });
  }

  private clean(params: Record<string, string | number | undefined>): Record<string, string> {
    return Object.fromEntries(Object.entries(params).filter(([, value]) => value !== undefined && value !== '').map(([key, value]) => [key, String(value)]));
  }
}
