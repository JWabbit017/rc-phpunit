import { Table } from "./table.js";

const table = new Table("table");

document.querySelector("button").addEventListener("click", () => {
  table.postTable(document.querySelector("select").value);
})