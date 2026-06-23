import { Component } from '@angular/core';

@Component({
  selector: 'app-biostar-config',
  standalone: true,
  template: `
    <div class="toolbar">
      <div>
        <h1>Configuration Biostar</h1>
        <p>Paramètres SQL Server, offset horaire et test connexion.</p>
      </div>
    </div>

    <section class="form-panel">
      <div class="form-grid">
        <label>Serveur SQL <input placeholder="sqlsrv-host"></label>
        <label>Base <input placeholder="punchlog"></label>
        <label>Utilisateur <input></label>
        <label>Mot de passe <input type="password"></label>
        <label>Offset minutes <input type="number" value="0"></label>
      </div>
      <div class="toolbar" style="padding: 0 18px 18px">
        <button class="btn">Tester</button>
        <button class="btn primary">Enregistrer</button>
      </div>
    </section>
  `,
})
export class BiostarConfigComponent {}

