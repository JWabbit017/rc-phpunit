"use strict";

export class Table {
  data;
  element;

  constructor(element) {
    const table = document.querySelector(element);

    if (element) {
      this.element = table;
    }
  }

  async setData(filter = null) {
    const body = {"filter": filter ?? "all"};
    
    const response = await fetch('./src/php/inventory_api.php', {"method": "POST", "body": body});

    const data = await response.json();

    this.data = data;
  }

  async postTable(filter = null) {
    await this.setData(filter);
    
    const html = this.generateHtmlTable();

    this.appendTable(html);
  }

  generateHtmlTable() {
    const table = "<tr><th>Cultivo</th><th>Cantidad</th></tr>";

    for (const item in this.data) {
      const value = this.data[item];

      table += `<tr><td>${item}</td><td>${value}</td></tr>`;
    }

    return table;
  }

  appendTable(html) {
    this.element.innerHTML = html;
  }
}