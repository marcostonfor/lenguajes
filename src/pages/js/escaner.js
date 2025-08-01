// src/pages/blog.astro

import fs from 'fs';
import path from 'path';

// Define el directorio que quieres escanear
const postsDirectory = path.join(process.cwd(), 'src', 'content', 'posts');

// Lee el contenido del directorio de forma síncrona
const filenames = fs.readdirSync(postsDirectory);

// Filtra para quedarte solo con los archivos .md o .mdx
const posts = filenames.filter(filename => filename.endsWith('.md') || filename.endsWith('.mdx'));

// Luego, puedes usar 'posts' para generar tus componentes
// Por ejemplo, renderizando una lista de enlaces
// {posts.map(post => <a href={`/blog/${post.replace('.md', '')}`}>{post}</a>)}

