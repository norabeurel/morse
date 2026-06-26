<?php

namespace Morse;
use Morse\Request;
use Morse\Word;

class Morse
{

  /**
   * @var Request
   */
  protected Request $request;

  /**
   * @var array
   */
  protected array $words = array();

  /**
   * @var array
   */
  protected array $errors = array();

  /**
   * Construct Morse
   */
  public function __construct()
  {
    $this->request = new Request();
  }

  /**
   * @return $this
   */
  public function execute(): morse
  {
    if($this->request->isPost())
    {
      if(!$this->request->getValueByFieldname('word'))
      {
        $this->addError("word", "Cette valeur est requise !!!");
      }

      if(count($this->errors) <= 0)
      {
        $wordsSends = $this->request->getValueByFieldname("word");
        $words = explode(" ", $wordsSends);

        foreach ($words as $word)
        {
          if ($word !== "") {
            $this->addWord($word);
          }

        }
      }
    }
    return $this;
  }

  /**
   * @return Request
   */
  public function getRequest(): Request
  {
    return $this->request;
  }

  /**
   * @param string $word
   *
   * @return $this
   */
  public function addWord(string $word): morse
  {
    $this->words[] = new Word($word);
    return $this;
  }

  /**
   * @return array
   */
  public function viewTransformWords(): array
  {
    $wordsTransforms = array();

    /** @var Word $word */
    foreach($this->getWords() as $word)
    {
      $wordsTransforms[] = $word->getWordTransform();
    }
    return $wordsTransforms;
  }

  /**
   * @return array
   */
  public function getWords(): array
  {
    return $this->words;
  }

  /**
   * @param array $words
   *
   * @return $this
   */
  public function setWords(array $words): morse
  {
    $this->words = $words;
    return $this;
  }

  /**
   * @param string $fieldname
   * @param string $message
   *
   * @return $this
   */
  public function addError(string $fieldname, string $message): morse
  {
    $this->errors[$fieldname] = $message;
    return $this;
  }

  /**
   * @param string $fieldname
   *
   * @return string|null
   */
  public function getErrorByFieldname(string $fieldname): ?string
  {
    return array_key_exists($fieldname, $this->errors) ? $this->errors[$fieldname] : null;
  }

  /**
   * @return array
   */
  public function getErrors(): array
  {
    return $this->errors;
  }

  /**
   * @param array $errors
   *
   * @return $this
   */
  public function setErrors(array $errors): morse
  {
    $this->errors = $errors;
    return $this;
  }

}