import fs from 'fs';
import path from 'path';

class Navegacion {
  constructor(tema) {
    this.tema = tema; // nombre del subdirectorio dentro de MD
  }

  // Construye un árbol de directorios y archivos de forma recursiva.
  buildFileTree(directory) {
    const tree = { files: [], dirs: {} };
    const items = fs.readdirSync(directory);

    for (const item of items) {
      const fullPath = path.join(directory, item);
      const stat = fs.statSync(fullPath);

      if (stat.isDirectory()) {
        tree.dirs[item] = this.buildFileTree(fullPath);
      } else if (item.endsWith('.md') || item.endsWith('.mdx')) {
        tree.files.push(item);
      }
    }
    return tree;
  }

  // Genera el menú HTML anidado a partir del árbol de archivos.
  generateHtmlMenu(tree, currentPath = '') {
    let html = '<ul>';

    // Ordenar y mostrar archivos primero
    const sortedFiles = tree.files.sort();
    for (const file of sortedFiles) {
      const linkPath = path.join(currentPath, file).replace(/\\/g, '/').replace(/\.mdx?$/, '');
      const fileName = path.basename(file);
      html += `<li><a href="/MD/${this.tema}/${linkPath}">${fileName}</a></li>`;
    }

    // Ordenar y mostrar subdirectorios después
    const sortedDirs = Object.keys(tree.dirs).sort();
    for (const dirName of sortedDirs) {
      const subTree = tree.dirs[dirName];
      // Solo crear el <li> si el directorio o sus subdirectorios tienen archivos
      if (this.hasFiles(subTree)) {
        const newPath = path.join(currentPath, dirName);
        html += `<li>${dirName}`;
        html += this.generateHtmlMenu(subTree, newPath); // Llamada recursiva
        html += `</li>`;
      }
    }

    html += '</ul>';
    return html;
  }
  
  // Función auxiliar para verificar si un árbol (o subárbol) contiene archivos.
  hasFiles(tree) {
    if (tree.files.length > 0) {
      return true;
    }
    for (const dir in tree.dirs) {
      if (this.hasFiles(tree.dirs[dir])) {
        return true;
      }
    }
    return false;
  }

  scanner() {
    const baseDir = path.join(process.cwd(), "src", "pages", "MD");
    const temaPath = path.join(baseDir, this.tema);

    if (!fs.existsSync(temaPath) || !fs.statSync(temaPath).isDirectory()) {
      throw new Error(`El tema "${this.tema}" no existe en MD/`);
    }

    // 1. Construir el árbol de archivos
    const fileTree = this.buildFileTree(temaPath);

    // 2. Generar el menú HTML desde el árbol
    const links = this.generateHtmlMenu(fileTree);

    return `
      <nav>
        <h2>${this.tema}</h2>
        ${links}
      </nav>
    `;
  }
}

export default Navegacion;
