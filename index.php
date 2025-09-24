<?php
declare(strict_types=1);

// ===== Clases =====
class Publicacion
{
    protected string $titulo;
    protected string $autor;

    public function __construct(string $titulo, string $autor)
    {
        $this->titulo = $titulo;
        $this->autor  = $autor;
    }

    public function descripcion(): string
    {
        return "“{$this->titulo}”, por {$this->autor}.";
    }
}

class Libro extends Publicacion
{
    private string $isbn;
    private int $paginas;

    public function __construct(string $titulo, string $autor, string $isbn, int $paginas)
    {
        parent::__construct($titulo, $autor);
        $this->isbn    = $isbn;
        $this->paginas = $paginas;
    }

    public function descripcion(): string
    {
        return "Libro: “{$this->titulo}” ({$this->paginas} págs.) - ISBN {$this->isbn} - Autor: {$this->autor}.";
    }

    public function esLargo(): bool
    {
        return $this->paginas >= 300;
    }
}

// ===== Uso =====
$pub = new Publicacion("Revista Tech", "Varios");
$lib = new Libro("Diseño de Software", "R. Martin", "978-0132350884", 464);

// Salida
echo $pub->descripcion() . "<br>";
echo $lib->descripcion() . "<br>";
echo $lib->esLargo() ? "Es un libro extenso." : "Es un libro corto.";
