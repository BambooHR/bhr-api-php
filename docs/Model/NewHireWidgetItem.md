# # NewHireWidgetItem

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **int** | Employee id. |
**preferred_first_name** | **string** | Nickname when set, otherwise first name. |
**last_name** | **string** |  |
**hire_date** | **\DateTime** | ISO 8601 date (YYYY-MM-DD). |
**profile_picture_url** | **string** | Medium-size profile photo URL, or default silhouette URL. | [optional]
**department** | **string** | Department display name. Null when the authenticated user cannot view the department field. | [optional]
**location** | **string** | Location display name. Null when the authenticated user cannot view the location field. | [optional]
**can_see_employee** | **bool** | Whether the authenticated user can navigate to the employee&#39;s profile. |
**get_to_know_you** | [**\BhrSdk\Model\CompletedQuestionsAndResponseDataObject[]**](CompletedQuestionsAndResponseDataObject.md) | Completed Get-To-Know-You questions and responses for the new hire. Null when the new hire has not completed any questions or any answer is hidden. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
