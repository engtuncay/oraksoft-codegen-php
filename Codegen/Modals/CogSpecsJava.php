<?php

namespace Codegen\Modals;

use Engtuncay\Phputils8\FiCores\FiString;


/**
 * Java Templates For Code Generator
 */
class CogSpecsJava implements ICogSpecs
{

  public function getTxLang(): string
  {
    return "Java";
  }


  /**
   * @param mixed $txEntityName
   * @return mixed
   */
  public function checkClassNameStd(mixed $txEntityName): string
  {
    if (!FiString::hasLowercaseLetter($txEntityName)) {
      $txEntityName = strtolower($txEntityName);
    }

    return ucfirst($txEntityName);
  }

  /**
   * @param mixed $fieldName
   * @return string
   */
  public function checkMethodNameStd(mixed $fieldName): string
  {
    return CgbUtils::convertToFirstCaseLower($fieldName);
  }
}
