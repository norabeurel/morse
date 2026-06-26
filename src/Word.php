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
    "CH" => "----",
    "a" => ".-",
    "A" => ".-",
    "b" => "-...",
    "B" => "-...",
    "c" => "-.-.",
    "C" => "-.-.",
    "d" => "-..",
    "D" => "-..",
    "e" => ".",
    "E" => ".",
    "f" => "..-.",
    "F" => "..-.",
    "g" => "--.",
    "G" => "--.",
    "h" => "....",
    "H" => "....",
    "i" => "..",
    "I" => "..",
    "j" => ".---",
    "J" => ".---",
    "k" => "-.-",
    "K" => "-.-",
    "l" => ".-..",
    "L" => ".-..",
    "m" => "--",
    "M" => "--",
    "n" => "-.",
    "N" => "-.",
    "o" => "---",
    "O" => "---",
    "p" => ".--.",
    "P" => ".--.",
    "q" => "--.-",
    "Q" => "--.-",
    "r" => ".-.",
    "R" => ".-.",
    "s" => "...",
    "S" => "...",
    "t" => "-",
    "T" => "-",
    "u" => "..-",
    "U" => "..-",
    "v" => "...-",
    "V" => "...-",
    "w" => ".--",
    "W" => ".--",
    "x" => "-..-",
    "X" => "-..-",
    "y" => "-.--",
    "Y" => "-.--",
    "z" => "--..",
    "Z" => "--..",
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
    "’" => ".----.",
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
    $lettersArray = mb_str_split($word, 1, "UTF-8");
    $wordTransform = "";
    $spaceletter = " ";
    foreach ($lettersArray as $letter)
    {
      $wordTransform .= $this->morsealphabet[$letter] . $spaceletter;
    }

    return $wordTransform;
  }
}