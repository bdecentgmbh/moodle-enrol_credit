@enrol @enrol_credit @javascript
Feature: Credit enrolment with a profile field chosen per instance
  In order to keep separate credit balances
  As an administrator
  I need to let teachers choose the profile field an enrolment instance spends

  Background:
    Given the following "custom profile fields" exist:
      | datatype | shortname     | name           | visible | locked |
      | text     | credit        | Credit         | 0       | 1      |
      | text     | productcredit | Product credit | 0       | 1      |
    And the following "courses" exist:
      | fullname | shortname |
      | Course 1 | C1        |
    And the following "users" exist:
      | username | firstname | lastname | email             | profile_field_credit | profile_field_productcredit |
      | student1 | Student   | One      | student1@test.com | 100                  | 30                          |
    And I log in as "admin"
    And I navigate to "Plugins > Enrolments > Manage enrol plugins" in site administration
    And I click on "Enable" "link" in the "Course credit enrolment" "table_row"
    And I navigate to "Plugins > Enrolments > Course credit enrolment" in site administration
    And I set the field "Profile field mapping" to "Credit (credit)"
    And I set the field "Profile fields per instance" to "Product credit (productcredit)"
    And I press "Save changes"

  Scenario: An instance deducts the credits of the profile field chosen for it
    Given I am on the "Course 1" "enrolment methods" page
    And I select "Course credit enrolment" from the "Add method" singleselect
    And I set the following fields to these values:
      | Credit cost           | 20                             |
      | Credits profile field | Product credit (productcredit) |
    And I press "Add method"
    And I log out
    When I am on the "Course 1" course page logged in as student1
    Then I should see "20 course credits will be deducted from your balance of 30."
    And I click on "Purchase" "button"
    And I should see "New section"
    And I log out
    And I am on the "Course 1" "enrolment methods" page logged in as admin
    And I click on "Edit" "link" in the "Course credit enrolment (Student)" "table_row"
    And the field "Credits profile field" matches value "Product credit (productcredit)"

  Scenario: Instances use the site-wide profile field by default
    Given I am on the "Course 1" "enrolment methods" page
    And I select "Course credit enrolment" from the "Add method" singleselect
    And the field "Credits profile field" matches value "Site default: Credit (credit)"
    And I set the field "Credit cost" to "20"
    And I press "Add method"
    And I log out
    When I am on the "Course 1" course page logged in as student1
    Then I should see "20 course credits will be deducted from your balance of 100."
