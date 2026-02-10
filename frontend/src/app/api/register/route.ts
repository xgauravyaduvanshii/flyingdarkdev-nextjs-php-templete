import { NextResponse } from "next/server";

const backendBaseUrl = process.env.BACKEND_BASE_URL || "http://localhost:8080";

export async function POST(request: Request) {
  try {
    const body = await request.json();
    const res = await fetch(`${backendBaseUrl}/api/public/register`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(body),
    });

    const text = await res.text();
    let data: any = null;
    try {
      data = text ? JSON.parse(text) : null;
    } catch {
      data = null;
    }

    return NextResponse.json(data || { message: "Unexpected response" }, {
      status: res.status,
    });
  } catch (error) {
    return NextResponse.json({ message: "Failed to register" }, { status: 500 });
  }
}
