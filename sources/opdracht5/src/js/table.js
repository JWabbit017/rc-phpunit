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

  async postTable(filter = "", instock = "") {
    await this.setData(filter, instock);
    
    const html = this.generateHtmlTable();

    this.appendTable(html);
  }

  async setData(filter = "", instock = "") {
    // Note: instock is a filter to only return an item if we have more than 0 supply
    const body = JSON.stringify({"filter": filter, "instock": instock === "on"});
    
    const response = await fetch('./src/php/inventory_api.php', {"method": "POST", "body": body});

    const data = await response.json();

    this.data = data;
  }

  generateHtmlTable() {
    const table = "<tr><th>Cultivo</th><th>Surtir</th><th>Precio</th></tr>";

    for (const item in this.data) {
      const value = this.data[item];
      const stock = value["stock"] ?? 0;
      const price = value["price"] ?? 0;

      table += `<tr><td>${item}</td><td>${stock}</td><td>${price}</td></tr>`;
    }

    return table;
  }

  appendTable(html) {
    this.element.innerHTML = html;
  }
}