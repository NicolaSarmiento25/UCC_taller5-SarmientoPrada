import { Component } from '@angular/core';
import { FormBuilder, FormGroup, Validators, ReactiveFormsModule } from '@angular/forms';
import { HttpClient } from '@angular/common/http';

@Component({
  selector: 'app-root',
  standalone: true,
  imports: [ReactiveFormsModule],
  templateUrl: './app.html'
})
export class AppComponent {

  form: FormGroup;

  constructor(private fb: FormBuilder, private http: HttpClient) {
    this.form = this.fb.group({
      nombres: ['', Validators.required],
      fecha_nacimiento: ['', Validators.required],
      genero: ['', Validators.required],
      fecha_visita: ['', Validators.required],
      nombre_medico: ['', Validators.required],
      genero_medicamentos: ['', Validators.required]
    });
  }

  guardar() {
    if (this.form.invalid) return;

    return this.http.post('http://localhost:8012/Taller2/Guardar.php', this.form.value)
      .subscribe({
        next: res => {
          console.log('Guardado correctamente', res);
          this.form.reset();
        },
        error: err => console.error(err)
      });
  }
}