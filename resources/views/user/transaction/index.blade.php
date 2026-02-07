<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Products') }}
            </h2>
     <a href="http://localhost:8000/transaction/create" class="bg-slate-700 text-sm rounded-md  px-4 py-2 hover:bg-slate-600" style="
    background-color: black;
    color: white;
">
    Create
</a>
        </div>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:
        px-6 lg:px-8">
            <table class="w-full">

                <thead class="bg-gray-50">
                    <tr class="border-b">
                        <th class="px-6 py-3 text-left">#</th>
                        <th class="px-6 py-3 text-left">Title</th>
                        <th class="px-6 py-3 text-left">Type</th>
                        <th class="px-6 py-3 text-left">Amount</th>
                        <th class="px-6 py-3 text-left">Balance Before</th>
                        <th class="px-6 py-3 text-left">Balance After</th>
                        <th class="px-6 py-3 text-left">User Name</th>
                        <th class="px-6 py-3 text-left">Created</th>
                        <th class="px-6 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @if ($transactions->isNotEmpty())
                        @foreach ($transactions as $transaction)
                            <tr class="border-b">
                                <td class="px-6 py-3 text-left">{{ $transaction->id }}</td>
                                <td class="px-6 py-3 text-left">{{ $transaction->title }}</td>
                                <td class="px-6 py-3 text-left">
                                    @if ($transaction->type == 'credit')
                                        <span
                                            class="px-3 py-1 text-sm font-semibold text-green-700 bg-green-100 rounded-full"
                                            style="
    background-color: green;
    color: white;
">
                                            + Credit
                                        </span>
                                    @else
                                        <span
                                            class="px-3 py-1 text-sm font-semibold text-green-700 bg-green-100 rounded-full"
                                            style="
    background-color: red;
    color: white;
">
                                            - Debit
                                        </span>
                                    @endif
                                </td>


                                <td class="px-6 py-3 text-left">{{ $transaction->amount }}</td>
                                <td class="px-6 py-3 text-left">₹{{ $transaction->balance_before }}</td>
                                <td class="px-6 py-3 text-left">{{ $transaction->balance_after }}</td>
                                <td class="px-6 py-3 text-left"> {{ $transaction->users->name }}
                                </td>
                                <td class="px-8 py-3 text-left">
                                    {{ \Carbon\Carbon::parse($transaction->created_at)->format('d M, Y') }}</td>
                                <td class="px-6 py-3 text-left">
                                    <div class="flex items-center space-x-2">
                                        @if ($transaction->status == 'completed')
                                            <span
                                                class="px-3 py-1 text-sm font-semibold text-green-700 bg-green-100 rounded-full"
                                                style="
    background-color: green;
    color: white;
">
                                                Success
                                            </span>
                                             @elseif ($transaction->status == 'pending')
                                            <span
                                                class="px-3 py-1 text-sm font-semibold text-gray-700 bg-green-100 rounded-full"
                                                style="
    background-color: red;
    color: white;
">
                                                Pending
                                            </span>
                                        

                                        @else
                                            <span
                                                class="px-3 py-1 text-sm font-semibold text-red-700 bg-green-100 rounded-full"
                                                style="
    background-color: red;
    color: white;
">
                                                Failed
                                            </span>
                                        @endif



                                    </div>
                                </td>

                            </tr>
                        @endforeach

                    @endif

                </tbody>
            </table>
            <div class="bg-white my-3">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
    <x-slot name="script">

        <script type="text/javascript">
            function deleteProduct(id) {
                if (confirm('Are you sure you want to delete this product?')) {
                    $.ajax({
                        url: "",
                        type: 'delete',
                        data: {
                            id: id
                        },
                        dataType: 'json',
                        headers: {
                            'x-csrf-token': '{{ csrf_token() }}'
                        },
                        success: function(response) {

                            // window.location.href = "";
                        }
                    })
                }
            }
        </script>

    </x-slot>

</x-app-layout>
