<?php

namespace Drupal\bhcc_jobs_search;

/**
 * Helper function to convert contract name to text.
 */
class DisplayContract {

  /**
   * Transform contract code to string for display.
   *
   * @param mixed $type
   *   String or int of the type to look up.
   *
   * @return string
   *   Contract string to display.
   */
  public function transformContract($type) {
    switch ($type) {
      case "1":
        $type = "Apprenticeship";
        break;

      case "2":
        $type = "Permanent";
        break;

      case "3":
        $type = "Bank";
        break;

      case "4":
        $type = "Casual";
        break;

      case "5":
        $type = "Fixed Term";
        break;

      case "6":
        $type = "Internship";
        break;

      case "7":
        $type = "Secondment";
        break;

      case "8":
        $type = "Volunteer";
        break;

      case "10":
        $type = "Term Time - Permanent";
        break;

      case "11":
        $type = "Term Time - Fixed Term";
        break;

      default:
        $type = "";
    }
    return $type;
  }

  /**
   * Transform job category code to string for display.
   *
   * @param mixed $type
   *   String or int of the type to look up.
   *
   * @return string
   *   Category string to display.
   */
  public function transformCategory($type) {
    switch ($type) {

      case "1":
        $type = "Administration & Clerical";
        break;

      case "2":
        $type = "Adult Learning";
        break;

      case "3":
        $type = "Analyst";
        break;

      case "4":
        $type = "Apprenticeships & Trainee";
        break;

      case "5":
        $type = "Architects";
        break;

      case "6":
        $type = "Audit";
        break;

      case "7":
        $type = "Bereavement";
        break;

      case "8":
        $type = "Building Control";
        break;

      case "9":
        $type = "Caretaking & Cleaning";
        break;

      case "10":
        $type = "Catering - Qualified";
        break;

      case "11":
        $type = "Childcare";
        break;

      case "12":
        $type = "Commissioning & Prevention";
        break;

      case "13":
        $type = "Communications";
        break;

      case "14":
        $type = "Community Development";
        break;

      case "15":
        $type = "Community Safety";
        break;

      case "16":
        $type = "Cultural Services";
        break;

      case "17":
        $type = "Customer Services";
        break;

      case "18":
        $type = "Democratic Services";
        break;

      case "19":
        $type = "Drivers";
        break;

      case "105":
        $type = "Education & Learning";
        break;

      case "106":
        $type = "Energy";
        break;

      case "107":
        $type = "Enforcement & Regulations";
        break;

      case "108":
        $type = "Engineering Technical";
        break;

      case "109":
        $type = "Environmental & Conservation";
        break;

      case "110":
        $type = "Environmental & Regulatory Services";
        break;

      case "111":
        $type = "Equalities";
        break;

      case "112":
        $type = "Estates Planning and Management";
        break;

      case "113":
        $type = "Fire & Rescue";
        break;

      case "114":
        $type = "Fundraising";
        break;

      case "115":
        $type = "Health & Safety";
        break;

      case "116":
        $type = "Highway Maintenance";
        break;

      case "117":
        $type = "Housing";
        break;

      case "118":
        $type = "Human Resources";
        break;

      case "119":
        $type = "Information Technology";
        break;

      case "120":
        $type = "Learning and Development";
        break;

      case "121":
        $type = "Legal";
        break;

      case "122":
        $type = "Libraries";
        break;

      case "123":
        $type = "Licensing";
        break;

      case "124":
        $type = "Lifeguards";
        break;

      case "125":
        $type = "Management";
        break;

      case "126":
        $type = "Occupational Therapy";
        break;

      case "127":
        $type = "Planning";
        break;

      case "128":
        $type = "Policy";
        break;

      case "129":
        $type = "Procurement";
        break;

      case "130":
        $type = "Project Management";
        break;

      case "131":
        $type = "Property";
        break;

      case "132":
        $type = "Public Health";
        break;

      case "133":
        $type = "Registrars";
        break;

      case "134":
        $type = "Revenues & Benefits";
        break;

      case "135":
        $type = "Safeguarding";
        break;

      case "136":
        $type = "Seafront";
        break;

      case "137":
        $type = "Security";
        break;

      case "138":
        $type = "Social Work - Childrens";
        break;

      case "139":
        $type = "Teaching & Leadership";
        break;

      case "140":
        $type = "Tourism";
        break;

      case "141":
        $type = "Trading Standards";
        break;

      case "142":
        $type = "Transportation and Highways";
        break;

      case "143":
        $type = "Volunteers";
        break;

      case "144":
        $type = "Waste Management";
        break;

      case "145":
        $type = "Youth and Community Workers";
        break;

      case "200":
        $type = "Catering - Unqualified";
        break;

      case "201":
        $type = "Support Staff - Education";
        break;

      case "202":
        $type = "Executive Senior Management";
        break;

      case "203":
        $type = "Finance";
        break;

      case "204":
        $type = "Social Work - Adults";
        break;

      case "207":
        $type = "Care - Adults";
        break;

      case "209":
        $type = "Cycling";
        break;

      default:
        $type = "";
    }
    return $type;
  }

  /**
   * Transform working pattern code to string for display.
   *
   * @param mixed $type
   *   String or int of the type to look up.
   *
   * @return string
   *   Pattern string to display.
   */
  public function transformPattern($type) {
    switch ($type) {

      case "15":
        $type = "Full Time";
        break;

      case "16":
        $type = "Part Time";
        break;

      case "17":
        $type = "Term Time only - Full time";
        break;

      case "18":
        $type = "Term Time only - Part time";
        break;

      case "19":
        $type = "Annualised Hours";
        break;

      case "67":
        $type = "Casual";
        break;

      case "76":
        $type = "Full Time or Part Time";
        break;

      default:
        $type = "";
    }
    return $type;
  }

  /**
   * Transform salary code to string for display.
   *
   * @param mixed $type
   *   String or int of the type to look up.
   *
   * @return string
   *   Salary string to display.
   */
  public function transformSalary($type) {
    switch ($type) {

      case "68":
        $type = "£0 - £9,999";
        break;

      case "69":
        $type = "£10,000 - £19,999";
        break;

      case "70":
        $type = "£20,000 - £29,999";
        break;

      case "71":
        $type = "£30,000 - £39,999";
        break;

      case "72":
        $type = "£40,000 - £49,999";
        break;

      case "73":
        $type = "£50,000 - £59,999";
        break;

      case "74":
        $type = "£60,000 - £69,999";
        break;

      case "75":
        $type = "£70,000 and over";
        break;

      default:
        $type = "";
    }
    return $type;
  }

}
