@extends('surat.surat-main')

@section('dashboard-body')
    <div class=" ml-48 mt-3">
        {{-- title --}}
        <h1 class=" text-4xl font-semibold text-black">View List Surat</h1>

        {{-- search bar --}}
        <div class=" mt-5 w-2/3">
            <form>
                <label for="default-search"
                    class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-gray-300">Search</label>
                <div class="relative">
                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="search" id="default-search"
                        class="block p-4 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-3xl border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                        placeholder="Search Kode Surat, judul, divisi, creator..." required="">
                    <button type="submit"
                        class="text-white absolute right-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
                </div>
            </form>
        </div>

        {{-- table contents --}}
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg w-11/12">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr style="text-align: center">
                        <th scope="col" class="px-6 py-3">
                            Nomor Surat
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Divisi
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Tanggal
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                            <a href="/detail">
                                IM/CPS/101/MKT/004/07/02/22/0001
                            </a>
                        </th>
                        <td class="px-6 py-4" style="text-align: center">
                            Engineering
                        </td>
                        <td class="px-6 py-4" style="text-align: center">
                            06/02/2022
                        </td>
                        <th scope="col" class="px-6 py-3 bg-yellow-400 text-white" style="text-align: center">
                            <a href="#">Waiting Approval</a>
                        </th>
                    </tr>
                    <tr
                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                            <a href="/detail">
                                IM/CPS/101/MKT/004/07/02/22/0001
                            </a>
                        </th>
                        <td class="px-6 py-4" style="text-align: center">
                            Engineering
                        </td>
                        <td class="px-6 py-4" style="text-align: center">
                            06/02/2022
                        </td>
                        <th scope="col" class="px-6 py-3 bg-green-500 text-white" style="text-align: center">
                            <a href="#">Approved</a>
                        </th>
                    </tr>
                    <tr
                        class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                            <a href="/detail">
                                IM/CPS/101/MKT/004/07/02/22/0001
                            </a>
                        </th>
                        <td class="px-6 py-4" style="text-align: center">
                            Finance Accounting
                        </td>
                        <td class="px-6 py-4" style="text-align: center">
                            10/02/2022
                        </td>
                        <th scope="col" class="px-6 py-3 bg-red-600 text-white" style="text-align: center">
                            <a href="#">Canceled</a>
                        </th>
                    </tr>
                    <tr class="bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-600">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 dark:text-white whitespace-nowrap">
                            <a href="/detail">
                                IM/CPS/101/MKT/004/07/02/22/0001
                            </a>
                        </th>
                        <td class="px-6 py-4" style="text-align: center">
                            HRGA
                        </td>
                        <td class="px-6 py-4" style="text-align: center">
                            13/02/2022
                        </td>
                        <th scope="col" class="px-6 py-3 bg-green-500 text-white" style="text-align: center">
                            <a href="#">Approved</a>
                        </th>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
@endsection
