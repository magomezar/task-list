import { Component, OnInit } from '@angular/core';
import { CommonModule } from '@angular/common';
import { TaskService } from '../../shared/services/task-service.service';
import { Task } from '../../shared/interfaces/task';
import { RouterModule } from '@angular/router';
import { FormBuilder, FormGroup, ReactiveFormsModule, Validators } from '@angular/forms';

import { ToastService } from '../../shared/services/toast.service';




@Component({
  selector: 'app-tasks',
  imports: [CommonModule, RouterModule, ReactiveFormsModule],
  templateUrl: './tasks.component.html',
  styleUrls: ['./tasks.component.scss']
})

export class TasksComponent implements OnInit {
  tasks: Task[] = [];
  taskSearch: Task [] = [];
  form: FormGroup;

  constructor(
    private fb: FormBuilder,
    private taskService: TaskService,
    private toastService: ToastService
  ) {
    this.form = this.fb.group({
      taskTitle: ['', [Validators.required, Validators.minLength(3)]],
      priority: [null, Validators.required],
      taskSearch: ['']
    });
  }

  //Filtro para busqueda de tareas
  private searchFilter(search: string): Task[] {
    if (!search.trim()) return this.tasks;
    return this.tasks.filter(task => task.title.toLowerCase().includes(search.toLowerCase().trim()));
  }

  ngOnInit(): void {
    this.loadTasks();

    this.form.get('taskSearch')?.valueChanges.subscribe(search => {
      //Usando directamente el valor del observable
      this.taskSearch = this.searchFilter(search); 
    });
  }

  loadTasks(): void {
    this.taskService.getTasks().subscribe(tasks => {
      this.tasks = tasks.sort((a, b) => a.title.localeCompare(b.title));
      this.taskSearch = this.searchFilter(this.form.value.taskSearch).sort((a, b) => a.title.localeCompare(b.title));;
    });
  }

  addTask(): void {
    if (!this.form.value.taskTitle.trim()) return;
    const newTask: Task = { id: 0, title: this.form.value.taskTitle.trim(), completed: false, priority: this.form.value.priority };
    this.taskService.addTask(newTask).subscribe(() => {
      //Vaciamos titulo y anulamos seleccion de prioridad                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       
      this.form.patchValue({ taskTitle: '' , priority: null });   
      this.loadTasks();
    });
    this.toastService.showToast('Task saved', 'success');
  }


  toggleTask(task: Task): void {
    task.completed = !task.completed;
    this.taskService.updateTask(task).subscribe(() => this.loadTasks());
    this.toastService.showToast('Task estate updated', 'warning');
  }

  deleteTask(id: number): void {
    this.taskService.deleteTask(id).subscribe(() => this.loadTasks());
    this.toastService.showToast('Task deleted', 'success');
  }
}
