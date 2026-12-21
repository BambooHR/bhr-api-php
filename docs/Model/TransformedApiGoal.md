# # TransformedApiGoal

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | The id of the goal. | [optional]
**title** | **string** | Title of the goal. | [optional]
**description** | **string** | A description of the goal. | [optional]
**percent_complete** | **int** | A percentage (0-100) that denotes how complete the goal is. | [optional]
**aligns_with_option_id** | **string** | The ID of the goal this goal is aligned with. Returns null when not aligned, or an empty string when the goal has no parent set. | [optional]
**shared_with_employee_ids** | **int[]** | Ids of the employees that have access to this goal. | [optional]
**due_date** | **string** | The due date of the goal. | [optional]
**completion_date** | **string** | ISO 8601 UTC timestamp of when the goal was completed. | [optional]
**last_changed_date_time** | **string** | ISO 8601 UTC timestamp of when the goal was last modified. | [optional]
**status** | **string** | The status of the goal. | [optional]
**milestones** | [**\BhrSdk\Model\TransformedApiGoalMilestonesInner[]**](TransformedApiGoalMilestonesInner.md) | All milestones for the individual goal. This array will not exist if milestones are not selected for this goal. | [optional]
**actions** | **object** | Actions that are available to a goal with milestones enabled. This object will not appear on a goal without milestones. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
