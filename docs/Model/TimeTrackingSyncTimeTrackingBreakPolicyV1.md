# # TimeTrackingSyncTimeTrackingBreakPolicyV1

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**name** | **string** | Name of the break policy | [optional]
**description** | **string** | Optional description of the break policy | [optional]
**all_employees_assigned** | **bool** | Whether all employees are assigned to this break policy | [optional]
**breaks** | [**\BhrSdk\Model\TimeTrackingCreateOrUpdateTimeTrackingBreakWithoutPolicyV1[]**](TimeTrackingCreateOrUpdateTimeTrackingBreakWithoutPolicyV1.md) | Collection of time tracking breaks to create or update without a policy | [optional]
**employee_ids** | **int[]** | The employees that should be assigned to this policy | [optional]
**attestation_required** | **bool** | Whether employees attest their breaks under this policy (Meal &amp; Rest Break Attestation). Requires at least one covered type and one attestable break. A sync replaces the whole policy, so an absent key stores false with no covered types. Ignored on input when the TIME_MEAL_REST_ATTESTATION release toggle is off for the company. | [optional]
**attestation_covered_types** | **string[]** | The break types employees attest for under this policy, a subset of MEAL and REST. Ignored on input when the TIME_MEAL_REST_ATTESTATION release toggle is off for the company. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
