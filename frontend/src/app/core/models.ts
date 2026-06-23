export interface Paginated<T> {
  data: T[];
  current_page: number;
  last_page: number;
  total: number;
}

export interface Dashboard {
  cours_du_jour: number;
  presences_du_jour: number;
  alertes_techniques: string[];
}

export interface HybridCourse {
  id: number;
  name: string;
  date: string;
  pointage_start_hour: string;
  heure_debut: string;
  heure_fin: string;
  tolerance: number;
  attendance_mode: 'normal' | 'bicheck';
  exit_capture_window?: number;
  tracking_method: 'biostar' | 'qr_code';
  annee_universitaire: string;
  etablissement_id: number;
  ville_id?: number;
  promotion_id: number;
  type_cours_id: number;
  enseignant_id: number;
  enseignant_name?: string;
  archived_at?: string | null;
}

export interface Student {
  id: number;
  nom: string;
  prenom: string;
  email: string;
  matricule: string;
}

export interface AttendanceState {
  id: number;
  etudiant_id: number;
  status: 'present' | 'late' | 'absent' | 'pending_entry' | 'pending_exit' | 'left_early';
  punch_in?: string;
  punch_out?: string;
  punch_time?: string;
  device_name?: string;
  source: string;
  etudiant?: {
    matricule: string;
    first_name: string;
    last_name: string;
  };
}

export interface AttendanceResponse {
  data: AttendanceState[];
  kpi: {
    total_attendus: number;
    presents: number;
    retards: number;
    absents: number;
    pending_entry: number;
    pending_exit: number;
  };
}
