# 📘 Curso de PHP

Este repositório contém anotações, exercícios e documentação do **Curso de PHP**.  
O objetivo é registrar a evolução dos estudos e servir como material de consulta.

---

## 📖 História do PHP
1. Para aprender PHP, é necessário conhecer **HTML** e **algoritmos**.  
2. HTML e PHP se conectam como **cliente-servidor**.  
3. PHP significa **Personal Home Page Tools**.  
4. PHP utiliza muitos comandos herdados do **Perl**.  
5. Atualmente, PHP é definido como **PHP: Hypertext Preprocessor**.

---

## ⚙️ Como funciona o PHP
1. **Client-side**: tecnologia do lado do cliente, responsável por carregar HTML e outros recursos.  
2. PHP utiliza o **Apache**, que interpreta o código PHP.  
3. **Server-side**: PHP roda no servidor.  
4. É necessário ter um servidor para executar PHP.  
5. Componentes básicos: **Apache, MySQL, PHP**.  
6. Plataformas disponíveis para diferentes sistemas operacionais:  
   - WAMP (Windows)  
   - LAMP (Linux)  
   - MAMP (MacOS)  

---

## 💻 Como instalar o PHP
1. Ferramenta recomendada: **PHP DevServer | Local PHP Development Environment**.  
2. IDEs e interpretadores: exemplo **PHPStorm**.  
3. Importante: o código PHP não aparece no cliente (mesmo em inspeção ou F12).

---

## 🔑 Variáveis em PHP
1. Funções de saída: `print` e `printf`.  
2. Toda variável começa com `$`.  
3. O símbolo `<-` funciona como `=`.  
4. Não é necessário declarar o tipo da variável.  
5. Tipos de variáveis:  
   - Inteiro → `int`, `integer`  
   - Real → `real`, `float`, `double`  
   - Caractere → `string`  
   - Lógico → `true = 1`, `false = vazio`  
6. Atenção: variáveis são **case-sensitive**.

---

## ➗ Operadores Aritméticos
1. PHP precisa de servidor para rodar.  
2. Ordem de resolução:  
   - Parênteses `()`  
   - Multiplicação, divisão, módulo  
   - Adição, subtração  
3. Funções matemáticas úteis:  
   - `abs()` → valor absoluto  
   - `pow()` → potenciação  
   - `sqrt()` → raiz quadrada  
   - `round()` → arredondamento  
   - `intval()` → parte inteira  
   - `number_format()` → formatação de números  

---

## 📥 Operadores de Atribuição
1. Atribuição = colocar conteúdo em uma variável.  
2. Operadores de incremento e decremento:  
   - Pré-incremento `++$a`  
   - Pós-incremento `$a++`  
   - Pré-decremento `--$a`  
   - Pós-decremento `$a--`  

---

## 🔍 Operadores Relacionais
- Maior: `$a > $b`  
- Menor: `$a < $b`  
- Maior ou igual: `$a >= $b`  
- Menor ou igual: `$a <= $b`  
- Diferente: `$a <> $b` ou `$a != $b`  
- Igual: `$a == $b`  
- Idêntico: `$a === $b`  
- Operador ternário: `expressão ? true : false`

### Operadores Lógicos
- `&&` → AND (ambos verdadeiros)  
- `||` → OR (um verdadeiro)  
- `xor` → exclusivo (um verdadeiro e outro falso)  
- `!` → negação  

---

## 🧩 Estruturas Condicionais
### Operador ternário
```php
$maior = $a > $b ? $a : $b;
# Curso_PHP
