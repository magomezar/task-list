import { Injectable } from '@angular/core';


@Injectable({
  providedIn: 'root'
})
export class ToastService {
  toast: { message: string; type: 'success' | 'error' | 'info' | 'warning' } | null = null;

  showToast(message: string, type: 'success' | 'error' | 'info' | 'warning' ) {
    this.toast = { message, type };

    setTimeout(() => this.toast = null, 3000);
  }

  closeToast(){
    this.toast = null;
  }
  
}
