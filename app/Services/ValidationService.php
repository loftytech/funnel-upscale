<?php

namespace App\Services;


class ValidationService {
    private array $required_fields = [];
    private array $accepted_fields = [];
    private array $rules = [];
    private array $fields = [];
    public string $message = "";


    public function __construct(array $fields) {
        $this->fields = $fields;
    }

    public function required(array $fields) : void {
        $this->required_fields = $fields;
    }

    public function accepted(array $fields) : void {
        $this->accepted_fields = $fields;
    }

    public function rule(string $field, string $value) : void {
        array_push($this->rules, [
            "$field" => $value
        ]);
    }

    private function checkRequiredFields () : bool {
        $error = false;
        foreach ($this->required_fields as $value) {
            if (!isset($this->fields[$value])) {
                $error = true;
                $this->message = "$value is a required field";
                break;
            }
        }
        return $error;
    }

    private function checkRules () : bool {
        $error = false;
        foreach ($this->rules as $rule) {
            if ($error) break;
            foreach ($rule as $rule_field => $value) {
                if ($error) break;
                $rule_arr = explode("|", str_replace(' ', '', $value));

                foreach ($rule_arr as $_rule) {
                    $sub_rule_arr = explode(":", $_rule);
                    $sub_rule_count = count($sub_rule_arr);

                    $active_rule = $sub_rule_arr[0];

                    if ($active_rule == "required" && !isset($this->fields[$rule_field])) {
                        $error = true;
                        $this->message = "$rule_field is a required field";
                        break;
                    }

                    if ($active_rule == "min" && $sub_rule_count > 1 && isset($this->fields[$rule_field])) {
                        $field_value = $this->fields[$rule_field];
                        $min_rule = (int) $sub_rule_arr[1];

                        if (strlen($field_value) < $min_rule) {
                            $error = true;
                            $this->message = "$rule_field must be greater than $min_rule characters";
                            break;
                        }
                    }

                    if ($active_rule == "max" && $sub_rule_count > 1 && isset($this->fields[$rule_field])) {
                        $field_value = $this->fields[$rule_field];
                        $max_rule = (int) $sub_rule_arr[1];

                        if (strlen($field_value) > $max_rule) {
                            $error = true;
                            $this->message = "$rule_field must be less than $max_rule characters";
                            break;
                        }
                    }

                    if ($active_rule == "email" && isset($this->fields[$rule_field])) {
                        $field_value = $this->fields[$rule_field];
                        $max_rule = (int) $sub_rule_arr[0];

                        if (!filter_var($field_value, FILTER_VALIDATE_EMAIL)) {
                            $error = true;
                            $this->message = "$field_value is not a valid email";
                            break;
                        }
                    }

                    if ($active_rule == "array" && isset($this->fields[$rule_field])) {
                        $field_value = $this->fields[$rule_field];
                        $max_rule = (int) $sub_rule_arr[0];

                        if (!is_array($field_value)) {
                            $error = true;
                            $this->message = "$rule_field is not an array";
                            break;
                        }
                    }

                    if ($active_rule == "numeric" && isset($this->fields[$rule_field])) {
                        $field_value = $this->fields[$rule_field];
                        $max_rule = (int) $sub_rule_arr[0];

                        $is_number = (int) $field_value;

                        if ($is_number == 0) {
                            $error = true;
                            $this->message = "$field_value is not an integer";
                            break;
                        }
                    }
                }
            }
        }
        return $error;
    }

    private function checkAcceptedFields () : bool {
        $error = false;
        foreach ($this->fields as $key => $value) {
            if (!in_array($key, $this->accepted_fields)) {
                $error = true;
                $this->message = "$key is not an accepted field";
                break;
            }
        }
        return $error;
    }

    public function validate() : bool {
        /*
            check for required fields
        */
        if (count($this->required_fields) > 0) {
            $error = $this->checkRequiredFields();

            if ($error) {
                return false;
                exit;
            }
        }

        /*
            check for accepted fields
        */
        if (count($this->accepted_fields) > 0) {
            $error = $this->checkAcceptedFields();

            if ($error) {
                return false;
                exit;
            }
        }


        /*
            check for rules fields
        */
        if (count($this->rules) > 0) {
            $error = $this->checkRules();

            if ($error) {
                return false;
                exit;
            }
        }

        return true;
    }
}
?>