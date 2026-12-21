# # TimeTrackingTimeTrackingBreakPolicyWithRelationsV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** | Unique identifier for the break policy | [optional] [readonly]
**name** | **string** | Name of the break policy | [optional]
**description** | **string** | Optional description of the break policy | [optional]
**all_employees_assigned** | **bool** | Whether all employees are assigned to this break policy | [optional]
**created_at** | **\DateTime** | ISO 8601 timestamp when the break policy was created | [optional] [readonly]
**updated_at** | **\DateTime** | ISO 8601 timestamp when the break policy was last updated | [optional] [readonly]
**deleted_at** | **\DateTime** | ISO 8601 timestamp when the break policy was deleted | [optional] [readonly]
**breaks** | [**\BhrSdk\Model\TimeTrackingTimeTrackingBreakV1[]**](TimeTrackingTimeTrackingBreakV1.md) | The breaks that are assigned to this policy | [optional]
**employee_ids** | **int[]** | The employees that are assigned to this policy | [optional]
**attestation_required** | **bool** | Whether employees attest their breaks under this policy (Meal &amp; Rest Break Attestation). Omitted from the response when the TIME_MEAL_REST_ATTESTATION release toggle is off for the company. | [optional]
**attestation_covered_types** | **string[]** | The break types employees attest for under this policy, a subset of MEAL and REST; empty when attestation is off. Omitted from the response when the TIME_MEAL_REST_ATTESTATION release toggle is off for the company. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
