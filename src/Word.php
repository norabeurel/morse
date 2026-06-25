<?php

namespace Morse;

class Word
{

  /**
   * @var string
   */
  protected string $word;

  /**
   * @var string|null
   */
  protected ?string $wordTransform = null;

  /**
   * @var array
   */
  protected array $morsealphabet = array(
    "ch" => "----",
    "a" => ".-",
    "b" => "-...",
    "c" => "-.-.",
    "d" => "-..",
    "e" => ".",
    "f" => "..-.",
    "g" => "--.",
    "h" => "....",
    "i" => "..",
    "j" => ".---",
    "k" => "-.-",
    "l" => ".-..",
    "m" => "--",
    "n" => "-.",
    "o" => "---",
    "p" => ".--.",
    "q" => "--.-",
    "r" => ".-.",
    "s" => "...",
    "t" => "-",
    "u" => "..-",
    "v" => "...-",
    "w" => ".--",
    "x" => "-..-",
    "y" => "-.--",
    "z" => "--..",
    "0" => "-----",
    "1" => ".----",
    "2" => "..---",
    "3" => "...--",
    "4" => "....-",
    "5" => ".....",
    "6" => "-....",
    "7" => "--...",
    "8" => "---..",
    "9" => "----.",
    "." => ".-.-.-",
    "," => "--..--",
    "?" => "..--..",
    "'" => ".----.",
    "!" => "-.-.--",
    "/" => "-..-.",
    "(" => "-.--.",
    ")" => "-.--.-",
    "&" => ".-...",
    ":" => "---...",
    ";" => "-.-.-.",
    "=" => "-...-",
    "+" => ".-.-.",
    "-" => "-....-",
    "_" => "..--.-",
    '"' => ".-..-.",
    "$" => "...-..-",
    "@" => ".--.-.",
    "ç" => "-.-..",
    "à" => ".--.-",
    "À" => ".--.-",
    "â" => ".-",
    "Â" => ".-",
    "ä" => ".-.-",
    "Ä" => ".-.-",
    "é" => "..-..",
    "É" => "..-..",
    "è" => ".-..-",
    "È" => ".-..-",
    "ê" => ".",
    "Ê" => ".",
    "ë" => ".",
    "Ë" => ".",
    "î" => "..",
    "Î" => "..",
    "ï" => "..",
    "Ï" => "..",
    "ô" => "---",
    "Ô" => "---",
    "ö" => "---.",
    "Ö" => "---.",
    "ù" => "..-",
    "Ù" => "..-",
    "û" => "..-",
    "Û" => "..-",
    "ü" => "..--",
    "Ü" => "..--",
    "ÿ" => "-.--",
    "Ÿ" => "-.--",
    "œ" => "--- .",
    "Œ" => "--- .",
    "æ" => ".-.-",
    "Æ" => ".-.-",
    "ñ" => "--.--"
  );

  /**
   * Construct Word
   */
  public function __construct(string $word)
  {
    $this->word = $word;
    $this->wordTransform = $this->wordTransform();
  }

  /**
   * @return string
   */
  public function getWord(): string
  {
    return $this->word;
  }

  /**
   * @param string $word
   *
   * @return $this
   */
  public function setWord(string $word): Word
  {
    $this->word = $word;
    return $this;
  }

  /**
   * @return string|null
   */
  public function getWordTransform(): ?string
  {
    return $this->wordTransform;
  }

  /**
   * @param string|null $wordTransform
   *
   * @return $this
   */
  public function setWordTransform(?string $wordTransform): Word
  {
    $this->wordTransform = $wordTransform;
    return $this;
  }

  /**
   *
   * @return string
   */
  protected function wordTransform(): string
  {
    $word = $this->word;
    $startLetter = substr($word,0,1);
    $louchebemPrefix = ctype_upper($startLetter) ? "L" : "l";

    $word = strtolower($word);
    $startLetter = strtolower($startLetter);
    if (in_array($startLetter, $this->voyelle)) {
      return "{$louchebemPrefix}{$word}";
    }
    $letters = mb_str_split(substr($word, 1), 1, "UTF-8");
    foreach ($letters as $letter) {
      if (!in_array($letter, $this->voyelle)) {
        $startLetter .= $letter;
      } else {
        break;
      }
    }
    $afterStartLetter = substr($word, strlen($startLetter));
    return "{$louchebemPrefix}{$afterStartLetter}{$startLetter}";

  }
}