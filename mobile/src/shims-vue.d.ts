// Memberi tahu editor bahwa berkas .vue boleh diimpor.
declare module '*.vue' {
  import type { DefineComponent } from 'vue';
  const komponen: DefineComponent<{}, {}, any>;
  export default komponen;
}