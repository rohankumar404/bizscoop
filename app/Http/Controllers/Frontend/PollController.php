<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Poll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PollController extends Controller
{
    public function vote(Request $request, Poll $poll)
    {
        if (!$poll->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'This poll is no longer active.',
            ], 404);
        }

        if (session()->has("voted_poll_{$poll->id}")) {
            return response()->json([
                'success' => false,
                'message' => 'You have already voted in this poll.'
            ], 422);
        }

        $request->validate([
            'option_index' => 'required|integer|min:0',
        ]);

        $optionIndex = (int) $request->input('option_index');
        $result = DB::transaction(function () use ($poll, $optionIndex) {
            $lockedPoll = Poll::query()->lockForUpdate()->findOrFail($poll->id);

            if (!$lockedPoll->is_active) {
                return ['error' => 'inactive'];
            }

            $options = $lockedPoll->options;
            if (!is_array($options) || !isset($options[$optionIndex])) {
                return ['error' => 'invalid_option'];
            }

            $options[$optionIndex]['votes'] = (isset($options[$optionIndex]['votes']) ? (int) $options[$optionIndex]['votes'] : 0) + 1;
            $lockedPoll->options = $options;
            $lockedPoll->save();

            return ['poll' => $lockedPoll];
        });

        if (($result['error'] ?? null) === 'inactive') {
            return response()->json([
                'success' => false,
                'message' => 'This poll is no longer active.',
            ], 404);
        }

        if (($result['error'] ?? null) === 'invalid_option') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid choice option selected.'
            ], 400);
        }

        session()->put("voted_poll_{$poll->id}", true);

        $poll = $result['poll'];

        return response()->json([
            'success' => true,
            'message' => 'Thank you for voting!',
            'options' => $poll->options_with_percentages,
            'total_votes' => $poll->total_votes
        ]);
    }
}
