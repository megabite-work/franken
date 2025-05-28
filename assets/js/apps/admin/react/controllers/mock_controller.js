import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
  static targets = ['input'];

  connect() {
    // on change input element
    this.element.addEventListener('input', (event) => {
      this.element.value = this.capitalizeFirstLetter(event.target.value);
    });
  }

  capitalizeFirstLetter(value) {
    if (typeof value !== 'string' || value.length === 0) {
      return value;
    }
    return value.charAt(0).toUpperCase() + value.slice(1);
  }
}
